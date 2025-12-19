<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            return;
        }

        $announcements = [
            [
                'title' => 'Dibuka Pendaftaran Kolaborasi Semester Gasal 2025',
                'message' => "Dinkominfo Kabupaten Banyumas membuka kesempatan kolaborasi bagi mahasiswa semester 5 ke atas.\n\nPersyaratan:\n- Mahasiswa aktif PTN/PTS\n- IPK minimal 3.0\n- Bersedia berkolaborasi minimal 2 bulan\n\nSegera daftarkan diri Anda melalui portal SIMPRO!",
                'is_active' => true,
            ],
            [
                'title' => 'Pengumuman Libur Nasional',
                'message' => 'Sehubungan dengan libur nasional, kantor Dinkominfo akan tutup pada tanggal 25-26 Desember 2025. Kegiatan akan dilanjutkan pada tanggal 27 Desember 2025.',
                'is_active' => true,
            ],
            [
                'title' => 'Workshop Machine Learning',
                'message' => "Akan diadakan workshop Machine Learning pada:\n\nTanggal: 5 Januari 2026\nWaktu: 09.00 - 15.00 WIB\nTempat: Ruang Rapat Lantai 2",
                'is_active' => false,
            ],
        ];

        foreach ($announcements as $data) {
            Announcement::create([
                'title' => $data['title'],
                'message' => $data['message'],
                'is_active' => $data['is_active'],
                'created_by' => $admin->id,
            ]);
        }
    }
}
