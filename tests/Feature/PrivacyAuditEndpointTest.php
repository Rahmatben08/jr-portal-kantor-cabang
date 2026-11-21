<?php

test('endpoint /cek-privasi merespons dengan status 200 dan seluruh pemeriksaan kepatuhan privasi berstatus PASS', function (): void {
    $response = $this->get('/cek-privasi');

    $response->assertOk()
        ->assertJson([
            'status' => 'PASS',
            'audit_stage' => 'Tahap 3 - Database, Model, Policy, dan Data Awal',
            'law_reference' => 'UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)',
        ])
        ->assertJsonPath('checks.forbidden_pii_columns', fn (string $val) => str_starts_with($val, 'PASS'))
        ->assertJsonPath('checks.model_encryption_casts', fn (string $val) => str_starts_with($val, 'PASS'))
        ->assertJsonPath('checks.database_at_rest_encryption', fn (string $val) => str_starts_with($val, 'PASS'))
        ->assertJsonPath('checks.data_minimization', fn (string $val) => str_starts_with($val, 'PASS'));
});
