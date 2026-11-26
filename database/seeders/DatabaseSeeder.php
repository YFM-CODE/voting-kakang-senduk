<?php

namespace Database\Seeders;

use App\Enums\KategoriKontestan;
use App\Enums\UserRole;
use App\Models\Kontestan;
use App\Models\PeriodeVoting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Administrator
        User::updateOrCreate(
            ['email' => 'admin@voting.com'],
            [
                'name' => 'Administrator Panitia',
                'no_hp' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => UserRole::ADMIN,
            ]
        );

        // 2. Akun Pemilih Simulasi 1
        User::updateOrCreate(
            ['email' => 'pemilih1@voting.com'],
            [
                'name' => 'Budi Santoso',
                'no_hp' => '085611112222',
                'password' => Hash::make('password123'),
                'role' => UserRole::PEMILIH,
            ]
        );

        // 3. Akun Pemilih Simulasi 2
        User::updateOrCreate(
            ['email' => 'pemilih2@voting.com'],
            [
                'name' => 'Siti Aminah',
                'no_hp' => '085633334444',
                'password' => Hash::make('password123'),
                'role' => UserRole::PEMILIH,
            ]
        );

        // 4. Periode Voting Aktif (Netral)
        PeriodeVoting::updateOrCreate(
            ['nama_periode' => 'Pemilihan Duta Wisata Kakang Senduk 2026'],
            [
                'tanggal_mulai' => now()->subDays(1),
                'tanggal_selesai' => now()->addDays(7),
                'status' => 'Aktif',
            ]
        );

        // 5. Data Simulasi Kontestan Kakang
        Kontestan::updateOrCreate(
            ['nomor_peserta' => 'K-01'],
            [
                'nama' => 'Ahmad Dani Pratama',
                'kategori' => KategoriKontestan::KAKANG->value,
                'foto' => 'kontestan/default-kakang.jpg',
                'tempat_lahir' => 'Ponorogo',
                'tanggal_lahir' => '2004-05-12',
                'asal_instansi' => 'SMAN 1 Ponorogo',
                'visi' => 'Menjadikan pariwisata budaya daerah dikenal hingga kancah internasional melalui media digital.',
                'misi' => "1. Membuat konten kreatif promosi wisata lokal.\n2. Menggandeng komunitas pemuda sadar wisata.\n3. Melestarikan seni tradisi daerah.",
                'prestasi' => 'Juara 1 Duta Baca Pelajar 2025',
                'deskripsi' => 'Pemuda yang aktif dalam kegiatan pelestarian budaya dan pengembangan pariwisata berbasis digital.',
            ]
        );

        Kontestan::updateOrCreate(
            ['nomor_peserta' => 'K-02'],
            [
                'nama' => 'Rizky Maulana Putra',
                'kategori' => KategoriKontestan::KAKANG->value,
                'foto' => 'kontestan/default-kakang.jpg',
                'tempat_lahir' => 'Madiun',
                'tanggal_lahir' => '2003-11-20',
                'asal_instansi' => 'Universitas Muhammadiyah Ponorogo',
                'visi' => 'Mewujudkan generasi muda yang berkarakter, berbudaya, dan berdaya saing global.',
                'misi' => "1. Edukasi sejarah dan budaya kepada pelajar.\n2. Promosi UMKM dan ekonomi kreatif sekitar destinasi wisata.",
                'prestasi' => 'Finalis Debat Bahasa Inggris Tingkat Provinsi 2025',
                'deskripsi' => 'Mahasiswa ilmu komunikasi yang memiliki minat besar pada pengembangan ekonomi kreatif dan ekowisata.',
            ]
        );

        // 6. Data Simulasi Kontestan Senduk
        Kontestan::updateOrCreate(
            ['nomor_peserta' => 'S-01'],
            [
                'nama' => 'Nabila Putri Maharani',
                'kategori' => KategoriKontestan::SENDUK->value,
                'foto' => 'kontestan/default-senduk.jpg',
                'tempat_lahir' => 'Ponorogo',
                'tanggal_lahir' => '2004-08-17',
                'asal_instansi' => 'SMAN 2 Ponorogo',
                'visi' => 'Mengangkat pesona wisata alam dan kearifan lokal sebagai ikon kebanggaan generasi muda.',
                'misi' => "1. Kampanye wisata ramah lingkungan.\n2. Kolaborasi dengan pelaku seni tradisional untuk pentas rutin.",
                'prestasi' => 'Juara 1 Tari Tradisional Tingkat Kabupaten 2025',
                'deskripsi' => 'Penari tradisional dan pegiat literasi budaya yang berdedikasi memajukan sektor pariwisata daerah.',
            ]
        );

        Kontestan::updateOrCreate(
            ['nomor_peserta' => 'S-02'],
            [
                'nama' => 'Ayu Kusuma Wardani',
                'kategori' => KategoriKontestan::SENDUK->value,
                'foto' => 'kontestan/default-senduk.jpg',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2003-02-28',
                'asal_instansi' => 'IAIN Ponorogo',
                'visi' => 'Sinergi pemuda dalam membangun citra pariwisata yang ramah, inklusif, dan berkelanjutan.',
                'misi' => "1. Mengoptimalkan pemasaran digital destinasi wisata tersembunyi.\n2. Pelatihan bahasa asing dasar bagi pelaku wisata lokal.",
                'prestasi' => 'Duta Kampus Berprestasi 2025',
                'deskripsi' => 'Mahasiswi pariwisata syariah yang aktif dalam berbagai kegiatan sosial dan pemberdayaan desa wisata.',
            ]
        );
    }
}
