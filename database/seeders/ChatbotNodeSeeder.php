<?php

namespace Database\Seeders;

use App\Models\ChatbotNode;
use Illuminate\Database\Seeder;

class ChatbotNodeSeeder extends Seeder
{
    public function run(): void
    {
        ChatbotNode::truncate();

        $umum = ChatbotNode::create([
            'label' => '📋 Informasi Umum',
            'type' => 'menu',
            'order' => 1,
        ]);

        ChatbotNode::create([
            'label' => 'Apa tujuan dari website ini?',
            'response_text' => 'Website ini digunakan untuk memfasilitasi proses pendaftaran dan pengelolaan project magang, penelitian, dan kolaborasi di Dinas Komunikasi dan Informatika Kabupaten Banyumas secara digital.',
            'type' => 'answer',
            'parent_id' => $umum->id,
            'order' => 1,
        ]);

        ChatbotNode::create([
            'label' => 'Siapa yang boleh mendaftar?',
            'response_text' => 'Sistem ini dapat digunakan oleh siswa SMA/SMK, mahasiswa diploma, maupun mahasiswa sarjana yang memerlukan kegiatan project atau magang di DINKOMINFO.',
            'type' => 'answer',
            'parent_id' => $umum->id,
            'order' => 2,
        ]);

        ChatbotNode::create([
            'label' => 'Perbedaan jenis project',
            'response_text' => "Setiap jenis project memiliki tujuan berbeda:\n\n1. Magang: Kegiatan praktik kerja yang berhubungan dengan kebutuhan akademik.\n2. Penelitian: Kegiatan pengumpulan data untuk keperluan tugas akhir atau penelitian akademik.\n3. Kolaborasi: Kerja sama project tertentu antara mahasiswa dan DINKOMINFO dalam pengembangan atau inovasi tertentu.",
            'type' => 'answer',
            'parent_id' => $umum->id,
            'order' => 3,
        ]);

        $akun = ChatbotNode::create([
            'label' => '👤 Akun & Profile',
            'type' => 'menu',
            'order' => 2,
        ]);

        ChatbotNode::create([
            'label' => 'Cara membuat akun',
            'response_text' => 'Pengguna dapat membuat akun dengan memilih menu Registrasi, kemudian pergi ke halaman profile guna mengisi data diri seperti nama lengkap, email aktif, no telepon, institusi asal, dan mengunggah dokumen Curriculum Vitae (CV).',
            'type' => 'answer',
            'parent_id' => $akun->id,
            'order' => 1,
        ]);

        ChatbotNode::create([
            'label' => 'Lupa password / tidak bisa login',
            'response_text' => 'Pastikan email dan kata sandi yang digunakan sudah benar. Jika masih tidak berhasil, silakan gunakan fitur Lupa Password untuk melakukan reset.',
            'type' => 'answer',
            'parent_id' => $akun->id,
            'order' => 2,
        ]);

        ChatbotNode::create([
            'label' => 'Cara mengganti data profil',
            'response_text' => 'Perubahan data diri hanya dapat dilakukan melalui menu Profile, atau dengan menghubungi admin apabila perubahan tidak dapat dilakukan secara mandiri.',
            'type' => 'answer',
            'parent_id' => $akun->id,
            'order' => 3,
        ]);

        $pendaftaran = ChatbotNode::create([
            'label' => '📝 Pendaftaran Project',
            'type' => 'menu',
            'order' => 3,
        ]);

        ChatbotNode::create([
            'label' => 'Cara mendaftar project',
            'response_text' => 'Untuk mendaftar pada project tertentu, pilih project yang diinginkan dari daftar project yang tersedia, kemudian baca informasi detail terkait project tersebut. Setelah memastikan project sesuai, klik tombol "Booking Project" untuk melakukan pendaftaran. Pastikan juga seluruh data diri pada halaman Profile telah terisi lengkap.',
            'type' => 'answer',
            'parent_id' => $pendaftaran->id,
            'order' => 1,
        ]);

        ChatbotNode::create([
            'label' => 'Di mana lihat persyaratan project?',
            'response_text' => 'Persyaratan setiap project tercantum pada halaman detail project yang dapat dibuka sebelum melakukan booking.',
            'type' => 'answer',
            'parent_id' => $pendaftaran->id,
            'order' => 2,
        ]);

        ChatbotNode::create([
            'label' => 'Cara cek status pendaftaran',
            'response_text' => 'Status pendaftaran dapat dilihat melalui menu "Status Booking" setelah pengguna melakukan login. Perubahan status juga akan diinfokan via Notifikasi. Jika dalam 14 hari tidak ada kabar, silakan hubungi admin.',
            'type' => 'answer',
            'parent_id' => $pendaftaran->id,
            'order' => 3,
        ]);

        ChatbotNode::create([
            'label' => 'Kenapa pendaftaran ditolak?',
            'response_text' => 'Penolakan dapat terjadi karena kuota penuh, tidak memenuhi persyaratan, atau dokumen yang diunggah belum sesuai. Silakan periksa kembali syarat project atau memilih project lain.',
            'type' => 'answer',
            'parent_id' => $pendaftaran->id,
            'order' => 4,
        ]);

        ChatbotNode::create([
            'label' => 'Boleh daftar lebih dari 1 project?',
            'response_text' => 'Pengguna diperbolehkan mendaftar lebih dari satu project. Namun, apabila telah diterima pada salah satu project, maka pendaftaran pada project lainnya akan dibatalkan otomatis oleh admin.',
            'type' => 'answer',
            'parent_id' => $pendaftaran->id,
            'order' => 5,
        ]);

        ChatbotNode::create([
            'label' => 'Cara membatalkan pendaftaran',
            'response_text' => 'Terkait teknis pembatalan project diperkenankan untuk menghubungi admin secara langsung melalui kontak resmi yang tersedia.',
            'type' => 'answer',
            'parent_id' => $pendaftaran->id,
            'order' => 6,
        ]);

        $dokumen = ChatbotNode::create([
            'label' => '📄 Dokumen & Upload',
            'type' => 'menu',
            'order' => 4,
        ]);

        ChatbotNode::create([
            'label' => 'Kenapa tidak bisa upload dokumen?',
            'response_text' => 'Periksa kembali format file (PDF atau DOCX), ukuran file, serta koneksi internet Anda. Pastikan file tidak melebihi batas ukuran yang ditentukan.',
            'type' => 'answer',
            'parent_id' => $dokumen->id,
            'order' => 1,
        ]);

        $kontak = ChatbotNode::create([
            'label' => '📞 Hubungi Admin',
            'type' => 'menu',
            'order' => 5,
        ]);

        ChatbotNode::create([
            'label' => 'Cara menghubungi admin',
            'response_text' => 'Pengguna dapat menghubungi admin melalui fasilitas Layanan Pengguna pada halaman Hubungi Kami, atau melalui kontak resmi yang disediakan dalam informasi kelembagaan pada website.',
            'type' => 'answer',
            'parent_id' => $kontak->id,
            'order' => 1,
        ]);
    }
}
