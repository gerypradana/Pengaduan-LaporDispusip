<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\User;

class ReportSeeder extends Seeder
{
    /**
     * Buat laporan dummy untuk testing
     */
    public function run(): void
    {
        // Ambil user dengan role 'user'
        $users = User::where('role', 'user')->get();
        
        // Ambil admin untuk tanggapan
        $admin = User::where('role', 'admin')->first();

        // Buat 15 laporan dummy
        foreach ($users as $user) {
            // Setiap user buat 5 laporan dengan status berbeda
            
            // Laporan baru (belum ditanggapi)
            Report::create([
                'user_id' => $user->id,
                'judul' => 'Jalan Rusak di Depan Pasar',
                'isi' => 'Jalan di depan pasar mengalami kerusakan parah dengan banyak lubang yang membahayakan pengendara. Mohon segera diperbaiki.',
                'lokasi' => 'Jl. Pasar Induk No. 15, Jakarta Timur',
                'status' => 'baru',
            ]);

            // Laporan sedang diproses
            Report::create([
                'user_id' => $user->id,
                'judul' => 'Lampu Jalan Mati',
                'isi' => 'Lampu penerangan jalan di area perumahan sudah mati sejak 2 minggu yang lalu. Kondisi malam sangat gelap dan rawan kejahatan.',
                'lokasi' => 'Perumahan Griya Asri Blok C',
                'status' => 'diproses',
                'tanggapan' => 'Laporan telah kami terima. Tim teknis sedang melakukan pengecekan dan akan segera melakukan perbaikan.',
                'admin_id' => $admin->id,
                'tanggapan_at' => now()->subDays(2),
            ]);

            // Laporan selesai
            Report::create([
                'user_id' => $user->id,
                'judul' => 'Sampah Menumpuk di TPS',
                'isi' => 'Tumpukan sampah di TPS sudah tidak diangkut selama beberapa hari sehingga menimbulkan bau dan lalat.',
                'lokasi' => 'TPS Jl. Melati Raya',
                'status' => 'selesai',
                'tanggapan' => 'Terima kasih atas laporannya. Sampah telah diangkut dan TPS sudah dibersihkan. Jadwal pengangkutan akan diperbaiki.',
                'admin_id' => $admin->id,
                'tanggapan_at' => now()->subDays(5),
            ]);

            // Laporan baru lainnya
            Report::create([
                'user_id' => $user->id,
                'judul' => 'Gorong-gorong Tersumbat',
                'isi' => 'Gorong-gorong di area ini tersumbat sampah sehingga saat hujan air menggenang dan banjir.',
                'lokasi' => 'Jl. Kenanga No. 42',
                'status' => 'baru',
            ]);

            // Laporan diproses
            Report::create([
                'user_id' => $user->id,
                'judul' => 'Pohon Rawan Tumbang',
                'isi' => 'Ada pohon besar yang sudah miring dan rawan tumbang, mengancam keselamatan warga dan kendaraan yang melintas.',
                'lokasi' => 'Jl. Raya Bogor KM 12',
                'status' => 'diproses',
                'tanggapan' => 'Tim Dinas Kehutanan akan melakukan survey dan tindakan pencegahan dalam waktu dekat.',
                'admin_id' => $admin->id,
                'tanggapan_at' => now()->subDay(),
            ]);
        }
    }
}