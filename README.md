# 📚 RPLibrary Backend API

**RPLibrary** adalah sistem manajemen perpustakaan yang dikembangkan sebagai penugasan Role Backend untuk **Oprec Admin Lab RPL 2026**. Proyek ini bertujuan untuk mendigitalisasi sistem manajemen dan peminjaman koleksi buku di Lab RPL agar seluruh mahasiswa dapat dengan mudah mencari dan meminjam materi pembelajaran.

## 🌟 Deskripsi Proyek

Mas Aldeen menginisiasi proyek ini dengan satu visi: *Membuat buku-buku berkualitas di Lab RPL agar lebih terjangkau dan banyak diakses oleh mahasiswa*. 

Sistem ini dibangun menggunakan arsitektur antarmuka REST API terpadu yang menitikberatkan pada dua hal esensial: **Keamanan** *(Security)* dari penyalahgunaan stok, dan **Kestabilan Alur** *(Reliability)*. Mulai dari sistem status peminjaman hingga pembagian Hak Akses *(Roles)* dirancang secara terstruktur.

---

## 🛠️ Tech Stack & Justifikasi Utama

Proyek Backend ini sangat serius mengenai keamanan dan skalabilitas, sehingga ditopang menggunakan teknologi berikut:

- **Framework:** [Laravel 13 (PHP)](https://laravel.com/)
  *Justifikasi:* Ekosistem MVC Laravel menyediakan fitur bawaan modern (*Eloquent ORM, Form Request Validation*) yang kebal terhadap pola serangan awam (*SQL Injection, Cross-Site Scripting*). Kerangka kerjanya menjamin penyusunan _source code_ terstruktur rapi.
- **Database Subsystem:** **PostgreSQL**
  *Justifikasi:* Salah satu Relational Database Management System terbaik di pasaran untuk sistem transaksional kuat karena kestabilan operasional dan dukungannya terhadap kontrol konkurensi (ACID).
- **Authentication:** **Laravel Sanctum**
  *Justifikasi:* Mengamankan seluruh _Endpoint_ API menggunakan mekanisme *Token-Based Authentication*, membuat konektivitas sistem menjadi responsif baik dihubungkan dengan Web *(React/Vue)* maupun Mobile *(Flutter)* tanpa terbebani dengan protokol layaknya OAuth penuh.
- **REST Documentation Generator:** **Dedoc Scramble**
  *Justifikasi:* *Tools* inovatif yang membaca AST (Abstract Syntax Tree) PHP guna mereproduksi dokumentasi *OpenAPI (Swagger)* yang sangat interaktif dan ter-*update* sepenuhnya secara otomatis.

---

## 🔑 Implementasi Fitur Selesai (User Stories)

Beberapa skenario sistem (sesuai *User Story*) yang sudah sukses dihidupkan dalam API ini meliputi:

**Bagi Pengguna Umum (Mahasiswa):**
- [x] Otoritas mendaftar (`/api/register`) & login (`/api/login`)
- [x] Mengunggah _File_ Gambar Foto Profil / Avatar Pribadi (`/api/profile/avatar`)
- [x] Mencari melalui Judul (search) dan memfilter buku rujukan di kurikulum sesuai Tag
- [x] Meminjam buku fisik untuk dipelajari

*Catatan: Sistem secara keras mencegah seorang mahasiswa meminjam satu tipe buku 2 kali berturut-turut tanpa mengembalikannya.*

**Bagi Administrator:**
- [x] Rute Lapis Proteksi Tambahan memanfaatkan `AdminMiddleware` guna mencegah Eksploitasi Rute
- [x] Kontrol Manajemen Katalog Buku Berkoleksi [CRUD] Secara Penuh
- [x] Mengunggah Media Sampul/Cover Buku (`/api/books/{id}/cover`)
- [x] CRUD Manajemen Dinamis Tag / Kategori Buku **(Optional Task: Selesai)**
- [x] Memproses konfirmasi pengembalian buku (`/api/borrowings/{id}/return`) dan sistem akan menaikkan *(increment)* dan memulihkan nilai stok secara otomatis.

---

## 📖 Dokumentasi API Endpoint *(Interactive)*

Cara membaca struktur Data Request *(Input Payload)* beserta Status Code dari seluk-beluk *Endpoint* bisa secara interaktif dicoba dan dibaca dengan sangat cantik.

Anda cukup menyalakan Web Server secara lokal:
```bash
php artisan serve
```
Dan membuka halaman Interaktif OpenAPI di 👉 **`http://localhost:8000/docs/api`**

*Untuk penjelasan arsitektur API secara singkat dalam bentuk markdown, silakan akses ke dokumen [RPLIBRARY_API.md](./RPLIBRARY_API.md).*

---

*Dikembangkan dengan penuh ketelitian untuk Oprec Admin RPL 2026.* 🚀
