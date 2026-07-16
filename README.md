# CodeBlog — Aplikasi Blog Pribadi

Project Individu Mata Kuliah **Pemrograman Web Lanjut (IF-3204)**
Program Studi Teknik Informatika, Fakultas Teknik, Universitas Malikussaleh

Dibuat oleh: **[ZATALINI]** — NIM: **[240170116]**

---

## 📖 Deskripsi Aplikasi

CodeBlog adalah aplikasi blog pribadi berbasis **Laravel** yang memungkinkan seorang penulis (user yang sudah login) untuk membuat, mengedit, dan menghapus artikel serta kategori miliknya sendiri, sementara pengunjung umum dapat membaca artikel dan menulis komentar tanpa perlu login.

Aplikasi ini dibangun untuk melatih penguasaan konsep inti Laravel, meliputi:

- Routing & Controller (MVC)
- Eloquent ORM dan database migration
- Blade Templating Engine
- Authentication (login, register, logout) menggunakan Laravel Breeze
- Validasi form dan pengelolaan file (upload gambar thumbnail)

### Fitur Utama

**Autentikasi**
- Registrasi dengan validasi (nama wajib, email unik & format valid, password minimal 8 karakter + konfirmasi)
- Login dengan pesan error informatif
- Logout
- Dashboard yang hanya bisa diakses setelah login (middleware `auth`)

**Manajemen Artikel (CRUD)**
- Tambah artikel: judul, konten, kategori (dropdown), status (draft/published), upload gambar thumbnail (opsional)
- Tampilkan daftar artikel milik user yang sedang login di dashboard
- Edit & hapus artikel (hanya artikel milik sendiri)

**Manajemen Kategori (CRUD)**
- Kategori dikelola per-user (setiap user hanya melihat & mengatur kategorinya sendiri)
- Tambah, edit, hapus kategori (nama + deskripsi singkat)
- Kategori yang masih dipakai oleh artikel tidak bisa dihapus, untuk menjaga integritas data
- Slug kategori dibuat otomatis dari nama

**Halaman Publik (tanpa login)**
- Beranda menampilkan artikel berstatus *published* lengkap dengan thumbnail, judul, penulis, kategori, dan tanggal
- Halaman detail artikel yang menampilkan isi lengkap artikel
- Pencarian artikel berdasarkan judul/konten/kategori
- Filter artikel berdasarkan kategori

**Fitur Bonus — Komentar**
- Pengunjung (tanpa login) dapat menambahkan komentar pada halaman detail artikel
- Validasi form komentar (nama & isi komentar wajib diisi)
- Daftar komentar ditampilkan terurut dari yang terbaru

---

## 🗄️ Struktur Database

| Tabel | Kolom Utama |
|---|---|
| `users` | id, name, email (unique), password, timestamps *(bawaan Laravel Breeze)* |
| `categories` | id, **user_id** (FK → users), name, slug (unique), description, timestamps |
| `posts` (articles) | id, **user_id** (FK → users), **category_id** (FK → categories), title, content, image, status (enum: draft/published), timestamps |
| `comments` | id, **post_id** (FK → posts), name, content, timestamps |

**Relasi:**
- Satu `User` memiliki banyak `Category` dan banyak `Post` (`hasMany`)
- Satu `Category` memiliki banyak `Post` (`hasMany`) — satu `Post` dimiliki satu `Category` (`belongsTo`)
- Satu `Post` memiliki banyak `Comment` (`hasMany`) — satu `Comment` dimiliki satu `Post` (`belongsTo`)

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** Laravel 12.x
- **Database:** MySQL / MariaDB
- **Template Engine:** Blade
- **Autentikasi:** Laravel Breeze
- **CSS Framework:** Tailwind CSS
- **Dev Server:** Laragon / XAMPP

---

## 🚀 Cara Instalasi

### 1. Clone repositori
```bash
git clone [LINK_REPOSITORI_GITHUB_KAMU]
cd codeblog
```

### 2. Install dependency PHP
```bash
composer install
```

### 3. Install dependency JavaScript
```bash
npm install
```

### 4. Salin file environment
```bash
cp .env.example .env
```
> Di Windows (tanpa Git Bash), bisa dengan menyalin manual file `.env.example` lalu ganti nama menjadi `.env`.

### 5. Generate application key
```bash
php artisan key:generate
```

### 6. Konfigurasi database
Buka file `.env`, sesuaikan bagian berikut dengan database lokal kamu:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=codeblog
DB_USERNAME=root
DB_PASSWORD=
```
Buat database kosong bernama `codeblog` (atau sesuai nama yang kamu tulis di atas) lewat phpMyAdmin/HeidiSQL/Laragon.

### 7. Jalankan migration & seeder
```bash
php artisan migrate --seed
```
Perintah ini akan membuat seluruh tabel (`users`, `categories`, `posts`, `comments`, dst) sekaligus mengisi beberapa data contoh melalui seeder.

> Jika hanya ingin menjalankan migration tanpa seeder:
> ```bash
> php artisan migrate
> ```

### 8. Pastikan folder upload gambar dapat ditulis
Gambar thumbnail artikel disimpan di `public/uploads`. Pastikan folder ini ada dan dapat ditulis oleh aplikasi.

### 9. Build asset frontend
```bash
npm run dev
```
atau untuk versi produksi:
```bash
npm run build
```

### 10. Jalankan server lokal
```bash
php artisan serve
```
Buka browser ke `http://127.0.0.1:8000`

---

## 👤 Akun Demo

Untuk mencoba fitur dashboard, CRUD artikel, dan CRUD kategori tanpa perlu mendaftar akun baru, gunakan akun berikut (tersedia setelah menjalankan seeder):

| Email | Password |
|---|---|
| `[zata@example.com]` | `[password]` |

> Atau silakan mendaftar akun baru sendiri melalui halaman **Daftar** — tidak ada batasan jumlah pengguna.

---

## 📌 Catatan

- Halaman **Beranda** dan **detail artikel** dapat diakses tanpa login sesuai ketentuan project.
- Halaman **Dashboard**, **Manajemen Artikel**, dan **Manajemen Kategori** memerlukan login (dilindungi middleware `auth`).
- Komentar pada artikel dapat ditambahkan oleh siapa saja tanpa perlu login.
- Sumber starter template/referensi tutorial yang digunakan: **[cantumkan di sini jika ada, misalnya nama tutorial YouTube/artikel yang jadi referensi. Kosongkan/hapus baris ini jika seluruhnya dikerjakan mandiri]**

---

## 👨‍🏫 Informasi Mata Kuliah

- **Mata Kuliah:** Pemrograman Web Lanjut (IF-3204)
- **Dosen Pengampu:** Ar Razi, S.T., M.Cs
- **Semester:** Genap 2024/2025
- **Jenis Tugas:** Project Individu