import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import http from 'node:http';
import https from 'node:https';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const baseUrl = (process.argv[2] || process.env.BASE_URL || 'http://127.0.0.1:8018').replace(/\/$/, '');
const targetUrl = `${baseUrl}/kantor?keyword=palembang`;
const duration = Number(process.env.LOAD_DURATION_SECONDS || 30);
const levels = [10, 25, 50];

const percentile = (sorted, p) => {
    if (sorted.length === 0) return 0;
    const idx = (p / 100) * (sorted.length - 1);
    const lo = Math.floor(idx);
    const hi = Math.ceil(idx);
    if (lo === hi) return Number(sorted[lo].toFixed(2));
    return Number((sorted[lo] + (sorted[hi] - sorted[lo]) * (idx - lo)).toFixed(2));
};

const runNodeFallback = async (url, connections, durationSeconds) => {
    const parsedUrl = new URL(url);
    const client = parsedUrl.protocol === 'https:' ? https : http;
    const endAt = performance.now() + durationSeconds * 1000;
    const latencies = [];
    let status2xx = 0;
    let non2xx = 0;
    let errors = 0;
    let timeouts = 0;

    const singleRequest = () => new Promise((resolve) => {
        const t0 = performance.now();
        const req = client.request(
            parsedUrl,
            {
                method: 'GET',
                agent: false,
                timeout: 45000,
            },
            (res) => {
                res.on('data', () => {});
                res.on('end', () => {
                    const dt = performance.now() - t0;
                    latencies.push(dt);
                    if (res.statusCode && res.statusCode >= 200 && res.statusCode < 300) {
                        status2xx += 1;
                    } else {
                        non2xx += 1;
                    }
                    resolve();
                });
            }
        );
        req.on('timeout', () => {
            timeouts += 1;
            req.destroy();
            resolve();
        });
        req.on('error', () => {
            errors += 1;
            resolve();
        });
        req.end();
    });

    const worker = async () => {
        while (performance.now() < endAt) {
            await singleRequest();
        }
    };

    const startedAt = performance.now();
    await Promise.all(Array.from({ length: connections }, () => worker()));
    const elapsedSec = (performance.now() - startedAt) / 1000;

    const sorted = latencies.sort((a, b) => a - b);
    const totalCompleted = status2xx + non2xx;
    return {
        runner: 'node-http-fallback',
        connections,
        duration_seconds: durationSeconds,
        requests_per_sec_avg: Number((totalCompleted / elapsedSec).toFixed(2)),
        latency_ms_p50: percentile(sorted, 50),
        latency_ms_p90: percentile(sorted, 90),
        latency_ms_p97_5: percentile(sorted, 97.5),
        latency_ms_p99: percentile(sorted, 99),
        errors,
        timeouts,
        non2xx,
        status_2xx: status2xx,
    };
};

const results = {
    measured_at: new Date().toISOString(),
    target_url: targetUrl,
    duration_seconds: duration,
    runs: [],
};

for (const connections of levels) {
    console.log(`Running autocannon: ${connections} connections x ${duration}s -> ${targetUrl}`);
    const npxCmd = process.platform === 'win32' ? 'npx.cmd' : 'npx';
    const raw = execFileSync(
        npxCmd,
        ['-y', 'autocannon', '-c', String(connections), '-d', String(duration), '-t', '45', '-j', targetUrl],
        { encoding: 'utf8', maxBuffer: 20 * 1024 * 1024, shell: process.platform === 'win32' }
    );
    const parsed = JSON.parse(raw);
    const totalResponses = (parsed['2xx'] ?? 0) + (parsed.non2xx ?? 0) + (parsed.errors ?? 0) + (parsed.timeouts ?? 0);

    if (totalResponses === 0) {
        console.log(`autocannon returned 0 responses on ${process.platform}; running Node HTTP fallback for ${connections} connections...`);
        results.runs.push(await runNodeFallback(targetUrl, connections, duration));
    } else {
        results.runs.push({
            runner: 'autocannon',
            connections,
            duration_seconds: duration,
            requests_per_sec_avg: parsed.requests?.average ?? null,
            latency_ms_p50: parsed.latency?.p50 ?? null,
            latency_ms_p90: parsed.latency?.p90 ?? null,
            latency_ms_p97_5: parsed.latency?.p97_5 ?? null,
            latency_ms_p99: parsed.latency?.p99 ?? null,
            errors: parsed.errors ?? 0,
            timeouts: parsed.timeouts ?? 0,
            non2xx: parsed.non2xx ?? 0,
            status_2xx: parsed['2xx'] ?? 0,
        });
    }
}

const outDir = path.resolve(__dirname, '../../docs/evidence/performance');
fs.mkdirSync(outDir, { recursive: true });
const outFile = path.join(outDir, 'http-load-autocannon.json');
fs.writeFileSync(outFile, JSON.stringify(results, null, 2) + '\n', 'utf8');
console.log(`Saved: ${outFile}`);
console.table(results.runs);
