<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat 1 User dummy untuk penulis artikel (Jika sudah ada akun zata@example.com, ini akan mengambil atau membuat baru)
        $user = User::firstOrCreate(
            ['email' => 'zata@example.com'],
            [
                'name' => 'Zatalini',
                'password' => bcrypt('password'), // bawaan untuk login jika diperlukan
            ]
        );

        // 2. Buat 5 Kategori Pilihan yang Sesuai dengan Beranda Depan
        $kategori1 = Category::create(['name' => 'Pemrograman', 'slug' => 'pemrograman']);
        $kategori2 = Category::create(['name' => 'Web Dev', 'slug' => 'web-dev']);
        $kategori3 = Category::create(['name' => 'Mobile Dev', 'slug' => 'mobile-dev']);
        $kategori4 = Category::create(['name' => 'Database', 'slug' => 'database']);
        $kategori5 = Category::create(['name' => 'UI/UX Design', 'slug' => 'ui-ux-design']);

        // 3. Daftar data Artikel asli yang berbobot dan terstruktur
        $postsData = [
            [
                'title' => 'algoritma k-means',
                'category_id' => $kategori1->id, // Pemrograman
                'content' => "Algoritma K-Means merupakan salah satu metode clustering non-hierarki yang sangat populer digunakan dalam dunia Data Science dan Machine Learning. Tujuan utama dari algoritma ini adalah untuk membagi sekumpulan data menjadi beberapa kelompok (cluster) berdasarkan kemiripan karakteristiknya, di mana data dengan sifat yang mirip akan dikelompokkan ke dalam satu cluster yang sama.\n\nProses perhitungan K-Means dimulai dengan menentukan jumlah cluster (nilai K) yang diinginkan secara acak sebagai pusat cluster awal (centroid). Selanjutnya, algoritma akan menghitung jarak antara setiap data dengan seluruh centroid menggunakan rumus Euclidean Distance. Data kemudian akan dimasukkan ke dalam cluster yang memiliki jarak centroid terdekat.\n\nK-Means sangat efektif digunakan untuk menangani dataset dalam jumlah besar, seperti untuk segmentasi pasar konsumen, analisis pola perilaku pengunjung web, hingga pengelompokan tingkat gizi pada balita."
            ],
            [
                'title' => 'Belajar Laravel 11 untuk Pemula (Lengkap)',
                'category_id' => $kategori2->id, // Web Dev
                'content' => "Laravel 11 hadir membawa banyak penyederhanaan struktur folder dan peningkatan performa yang signifikan dibandingkan versi sebelumnya. Bagi pemula yang baru terjun ke dunia web development, Laravel merupakan pilihan framework PHP terbaik karena menyediakan dokumentasi yang sangat lengkap serta ekosistem yang ramah developer.\n\nUntuk memulai belajar Laravel 11, pastikan perangkat komputer kamu sudah terinstal PHP versi terbaru dan Composer sebagai pembuat dependency manager. Fitur utama seperti routing, controller, blade templating, dan Eloquent ORM harus dikuasai terlebih dahulu sebelum melangkah ke pembuatan logika sistem aplikasi yang lebih rumit."
            ],
            [
                'title' => 'Tips Mendesain UI yang User Friendly',
                'category_id' => $kategori5->id, // UI/UX Design
                'content' => "Mendesain antarmuka pengguna (User Interface) bukan hanya soal membuat tampilan yang cantik atau estetik semata, melainkan bagaimana pengguna dapat berinteraksi dengan aplikasi secara mudah dan tanpa hambatan. Prinsip utama dalam UI/UX design adalah kejelasan (clarity) dan konsistensi, di mana elemen navigasi seperti tombol, ikon, dan menu diletakkan pada posisi yang mudah dipahami.\n\nLangkah pertama yang harus diperhatikan adalah pemilihan kontras warna dan tipografi. Pastikan teks utama sangat mudah dibaca dengan ukuran font yang proporsional dan tidak melelahkan mata. Selain itu, berikan ruang putih (white space) yang cukup di antara elemen desain agar layout tidak terlihat terlalu padat."
            ],
            [
                'title' => 'Cara Menghubungkan Database di Laravel',
                'category_id' => $kategori4->id, // Database
                'content' => "Menghubungkan aplikasi Laravel dengan sistem manajemen database (RDBMS) seperti MySQL merupakan langkah paling awal dan krusial sebelum kamu mulai membangun fitur CRUD yang dinamis. Laravel mempermudah proses ini secara instan melalui file konfigurasi lingkungan yang bernama .env yang terletak di direktori utama proyek kamu.\n\nUntuk menghubungkannya menggunakan XAMPP, pastikan modul Apache dan MySQL di XAMPP Control Panel sudah dalam posisi aktif (Running). Setelah itu, buka file .env di VS Code kamu, lalu cari baris konfigurasi yang diawali dengan DB_. Ubah nilai DB_DATABASE sesuai dengan nama database yang sudah kamu buat sebelumnya di phpMyAdmin."
            ],
            [
                'title' => 'Mengenal Fungsi Migration dan Seeder',
                'category_id' => $kategori4->id, // Database
                'content' => "Dalam pengembangan aplikasi berbasis tim, mengelola struktur database sering kali memicu konflik jika dilakukan secara manual. Laravel mengatasi masalah ini secara cerdas dengan menyediakan dua fitur andalan, yaitu Database Migration dan Database Seeder, yang bertindak sebagai pengontrol versi (version control) untuk database kamu.\n\nMigration memungkinkan kamu untuk menulis struktur tabel, kolom, tipe data, hingga relasi foreign key langsung menggunakan kode PHP tanpa perlu menyentuh SQL mentah. Sementara itu, Seeder berfungsi untuk mengisi tabel-tabel kosong tersebut dengan data tiruan (dummy data) secara otomatis."
            ],
            [
                'title' => 'Gaya Hidup Minimalis Mahasiswa IT',
                'category_id' => $kategori1->id, // Pemrograman
                'content' => "Menjadi seorang mahasiswa jurusan IT atau Ilmu Komputer sering kali diidentikkan dengan jam tidur yang berantakan, tumpukan tugas pemrograman yang tiada habisnya, dan meja kerja yang dipenuhi kabel serta perangkat elektronik. Namun, belakangan ini tren gaya hidup minimalis mulai banyak diadopsi oleh mahasiswa IT untuk menjaga produktivitas dan kesehatan mental mereka.\n\nGaya hidup minimalis bagi mahasiswa IT tidak hanya diterapkan pada ruang fisik, melainkan juga pada lingkungan digital (digital decluttering). Hal ini dimulai dari merapikan file proyek di laptop, menghapus aplikasi yang jarang digunakan, hingga menyusun struktur direktori kodingan yang bersih."
            ]
        ];

        // 4. Eksekusi pembuatan data postingan artikel ke database
        foreach ($postsData as $data) {
            Post::create([
                'user_id' => $user->id,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'content' => $data['content'],
                'status' => 'published',
                'image' => null // Bawaan awal kosong, user bisa upload nanti lewat dashboard
            ]);
        }
    }
}