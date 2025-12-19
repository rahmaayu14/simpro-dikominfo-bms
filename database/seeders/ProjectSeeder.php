<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            return;
        }

        $projects = [
            [
                'title' => 'Pengembangan Sistem Informasi Desa Digital',
                'description' => 'Project pengembangan sistem informasi untuk mendukung digitalisasi pelayanan desa di Kabupaten Banyumas. Meliputi pembuatan website desa, aplikasi mobile, dan integrasi data kependudukan.',
                'category' => 'kolaborasi',
                'status' => 'open',
                'quota' => 5,
                'mentor_name' => 'Dr. Agus Prasetyo',
                'mentor_position' => 'Kepala Bidang Aplikasi Informatika',
                'requirements' => "- Mahasiswa aktif semester 5 ke atas\n- Menguasai PHP/Laravel atau React\n- Memiliki laptop sendiri\n- Bersedia kerja full-time selama magang",
                'start_date' => now()->addWeeks(2),
                'end_date' => now()->addMonths(3),
            ],
            [
                'title' => 'Penelitian Implementasi Smart City di Kabupaten Banyumas',
                'description' => 'Penelitian tentang penerapan konsep smart city di Kabupaten Banyumas, khususnya dalam bidang smart governance dan smart living.',
                'category' => 'penelitian',
                'status' => 'open',
                'quota' => 2,
                'mentor_name' => 'Dr. Tri Wulandari, M.Kom',
                'mentor_position' => 'Peneliti Senior',
                'requirements' => "- Mahasiswa S1/S2 jurusan terkait\n- Memiliki kemampuan analisis data\n- Tertarik dengan topik smart city",
                'start_date' => now()->addWeeks(1),
                'end_date' => now()->addMonths(6),
            ],
            [
                'title' => 'Kolaborasi IT Support Dinkominfo',
                'description' => 'Program kolaborasi untuk mahasiswa yang ingin belajar tentang pengelolaan infrastruktur IT di instansi pemerintah.',
                'category' => 'kolaborasi',
                'status' => 'open',
                'quota' => 3,
                'mentor_name' => 'Andi Kurniawan, S.Kom',
                'mentor_position' => 'Staff IT',
                'requirements' => "- Mahasiswa semester 6-7\n- Jurusan Teknik Informatika/Sistem Informasi\n- Memahami dasar jaringan komputer",
                'start_date' => now()->addWeeks(3),
                'end_date' => now()->addMonths(2),
            ],
            [
                'title' => 'Penelitian Desain Grafis & Konten Media Sosial',
                'description' => 'Penelitian untuk mahasiswa desain yang tertarik membuat konten visual untuk media sosial Dinkominfo Banyumas.',
                'category' => 'penelitian',
                'status' => 'closed',
                'quota' => 2,
                'mentor_name' => 'Ratna Dewi, S.Sn',
                'mentor_position' => 'Staf Humas',
                'requirements' => "- Mahasiswa jurusan DKV/Desain\n- Menguasai Adobe Photoshop & Illustrator\n- Kreatif dan update tren desain",
                'start_date' => now()->subMonths(2),
                'end_date' => now()->subWeeks(2),
            ],
        ];

        foreach ($projects as $data) {
            Project::create([
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'description' => $data['description'],
                'category' => $data['category'],
                'status' => $data['status'],
                'quota' => $data['quota'],
                'mentor_name' => $data['mentor_name'],
                'mentor_position' => $data['mentor_position'],
                'requirements' => $data['requirements'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'created_by' => $admin->id,
            ]);
        }
    }
}
