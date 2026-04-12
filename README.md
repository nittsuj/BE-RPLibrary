## 🛠️ Tech Stack

- **Framework:** [Laravel 13 (PHP)](https://laravel.com/)
  Ekosistem MVC Laravel menyediakan fitur bawaan modern (*Eloquent ORM, Form Request Validation*) yang kebal terhadap pola serangan awam (*SQL Injection, Cross-Site Scripting*). Kerangka kerjanya menjamin penyusunan _source code_ terstruktur rapi.
- **Database Subsystem:** **PostgreSQL**
  Salah satu Relational Database Management System terbaik di pasaran untuk sistem transaksional kuat karena kestabilan operasional dan dukungannya terhadap kontrol konkurensi (ACID).
- **Authentication:** **Laravel Sanctum**
  Mengamankan seluruh _Endpoint_ API menggunakan mekanisme *Token-Based Authentication*, membuat konektivitas sistem menjadi responsif baik dihubungkan dengan Web *(React/Vue)* maupun Mobile *(Flutter)* tanpa terbebani dengan protokol layaknya OAuth penuh.
- **REST Documentation Generator:** **Dedoc Scramble**
  *Tools* inovatif yang membaca AST (Abstract Syntax Tree) PHP guna mereproduksi dokumentasi *OpenAPI (Swagger)* yang sangat interaktif dan ter-*update* sepenuhnya secara otomatis.

---

## 🔑 Implementasi Fitur Selesai (User Stories)

**Bagi Pengguna Umum (Mahasiswa):**
- [x] Otoritas mendaftar (`/api/register`) & login (`/api/login`)
- [x] Mengunggah _File_ Gambar Foto Profil / Avatar Pribadi (`/api/profile/avatar`)
- [x] Mencari melalui Judul (search) dan memfilter buku rujukan di kurikulum sesuai Tag
- [x] Meminjam buku fisik untuk dipelajari

**Bagi Administrator:**
- [x] Rute Lapis Proteksi Tambahan memanfaatkan `AdminMiddleware` guna mencegah Eksploitasi Rute
- [x] Kontrol Manajemen Katalog Buku Berkoleksi [CRUD] Secara Penuh
- [x] Mengunggah Media Sampul/Cover Buku (`/api/books/{id}/cover`)
- [x] CRUD Manajemen Dinamis Tag / Kategori Buku **(Optional Task: Selesai)**
- [x] Memproses konfirmasi pengembalian buku (`/api/borrowings/{id}/return`) dan sistem akan menaikkan *(increment)* dan memulihkan nilai stok secara otomatis.
