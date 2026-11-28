<?php

namespace App\Console\Commands;

use App\Models\Office;
use Illuminate\Console\Command;

class ReportOfficesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'offices:report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menampilkan laporan ringkasan data kantor cabang dan kantor pelayanan';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $offices = Office::query()->with('parent')->orderBy('type')->orderBy('name')->get();

        if ($offices->isEmpty()) {
            $this->components->warn('Belum ada data kantor di database. Jalankan `php artisan offices:import` terlebih dahulu.');

            return self::SUCCESS;
        }

        $tableData = $offices->values()->map(fn (Office $o): array => [
            'ID' => $o->id,
            'Tipe' => $o->type->label(),
            'Nama Kantor' => $o->name,
            'Kota / Kab' => $o->city,
            'Provinsi' => $o->province,
            'Kantor Induk' => $o->parent?->name ?? '— (Pusat)',
            'Klaim' => $o->handles_claims ? 'Ya' : 'Tidak',
            'Sumber Jam' => $o->hours_source?->label() ?? 'Belum',
            'Aktif' => $o->is_active ? 'Ya' : 'Tidak',
        ])->all();

        $this->table(
            ['ID', 'Tipe', 'Nama Kantor', 'Kota / Kab', 'Provinsi', 'Kantor Induk', 'Klaim', 'Sumber Jam', 'Aktif'],
            $tableData
        );

        $this->components->info(sprintf(
            'Statistik: Total %d kantor (%d Kantor Pusat, %d Cabang/Wilayah, %d Kantor Pelayanan).',
            $offices->count(),
            $offices->where('type.value', 'head_office')->count(),
            $offices->whereIn('type.value', ['regional', 'branch'])->count(),
            $offices->where('type.value', 'service_post')->count(),
        ));

        return self::SUCCESS;
    }
}
