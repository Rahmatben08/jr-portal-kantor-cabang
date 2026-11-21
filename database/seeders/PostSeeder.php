<?php

namespace Database\Seeders;

use App\Enums\PostType;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PostSeeder extends Seeder
{
    /**
     * Seed post data idempoten untuk prototipe penelitian.
     */
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'himbauan-keselamatan-musim-hujan',
                'type' => PostType::Announcement,
                'title' => 'Himbauan Keselamatan Berkendara dan Kewaspadaan Musim Hujan',
                'body' => "Palembang (contoh) — Memasuki musim penghujan di wilayah Sumatera Selatan dan sekitarnya, PT Jasa Raharja Cabang Sumatera Selatan mengimbau seluruh pengguna jalan raya untuk senantiasa meningkatkan kewaspadaan saat berkendara guna menekan potensi risiko musibah kecelakaan lalu lintas.\n\nBerdasarkan data lapangan, kondisi jalan yang licin serta penurunan jarak pandang menjadi faktor dominan pemicu insiden lalu lintas. Pengemudi kendaraan roda dua maupun roda empat diharapkan memeriksa kelaikan teknis kendaraan secara berkala, khususnya fungsi pengereman, lampu penerangan utama, serta ketebalan alur tapak ban.\n\nBagi masyarakat yang membutuhkan konfirmasi lokasi kantor cabang atau ingin berkonsultasi mengenai kelengkapan berkas santunan, portal ini menyediakan layanan informasi direktori dan konsultasi pendahuluan yang terhubung langsung dengan petugas kantor perwakilan terdekat.",
                'published_at' => Carbon::parse('2026-11-18 09:00:00'),
            ],
            [
                'slug' => 'sosialisasi-hak-perlindungan-penumpang',
                'type' => PostType::News,
                'title' => 'Sosialisasi Hak Perlindungan Penumpang Angkutan Umum Resmi',
                'body' => "Palembang (contoh) — PT Jasa Raharja terus menggencarkan kegiatan edukasi dan sosialisasi kepada masyarakat pengguna moda angkutan umum jalan dan penyeberangan terkait pentingnya memilih armada resmi yang berizin dan terdaftar.\n\nSesuai amanat Undang-Undang Nomor 33 Tahun 1964 tentang Dana Pertanggungan Wajib Kecelakaan Penumpang, setiap penumpang yang sah pada kendaraan umum berizin berhak memperoleh jaminan perlindungan asuransi kecelakaan sejak saat naik hingga tiba di tujuan.\n\nMasyarakat diimbau memastikan tiket perjalanan yang dibeli merupakan tiket sah dari operator resmi yang telah mengikutsertakan iuran wajib perlindungan kecelakaan.",
                'published_at' => Carbon::parse('2026-11-15 14:30:00'),
            ],
            [
                'slug' => 'penyesuaian-jam-operasional-layanan',
                'type' => PostType::Announcement,
                'title' => 'Pemberitahuan Penyesuaian Jam Operasional Layanan Akhir Tahun',
                'body' => "Palembang (contoh) — Diberitahukan kepada seluruh masyarakat dan pengunjung kantor cabang, sehubungan dengan penyesuaian kalender kerja nasional pada akhir tahun 2026, jam pelayanan tatap muka di seluruh kantor perwakilan Sumatera Selatan akan tetap beroperasi dengan jadwal piket khusus.\n\nLayanan konsultasi santunan daring dan penelusuran status berkas melalui portal mandiri ini tetap dapat diakses 24 jam setiap hari untuk pengajuan pertanyaan atau pembuatan tiket konsultasi baru.",
                'published_at' => Carbon::parse('2026-11-10 08:00:00'),
            ],
        ];

        foreach ($posts as $data) {
            Post::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
