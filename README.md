# E07 - Deployment
Nama : Yesenia Valencia Wibowo\
NRP : 5025251182

Deskripsi : Web Todo List sebagai Study Planner mahasiswa dengan fitur CRUD Task, pilihan kategori Personal & Shared, deadline, dan Dark Mode dengan ungu as base warna website.

## Live URL
https://1182-todoapp.ifree.page

## Jenis Hosting
Shared hosting gratis (InfinityFree): Apache, PHP, MySQL (MariaDB), HTTPS.

<img width="2878" height="1558" alt="image" src="https://github.com/user-attachments/assets/181784d4-b6eb-4621-a5be-b5f300e7b1f8" />

## Langkah Deployment
1. Export database lokal dari phpMyAdmin (format SQL).
2. Buat akun InfinityFree, hosting account, dan database MySQL.
3. Import file SQL lewat phpMyAdmin InfinityFree.
4. Upload file aplikasi ke folder `htdocs`.
5. Buat file `.env` di server berisi data database InfinityFree.
6. Buka web dengan `https://`.
7. Tes CRUD, response code API, dan pastikan `/.env` tidak bisa dibuka.

## Endpoint

| Method | Endpoint | Fungsi | Berhasil |
|--------|----------|--------|----------|
| GET | `api.php` | Ambil semua tugas | 200 |
| GET | `api.php?category=personal` | Ambil tugas per kategori | 200 |
| GET | `api.php?id=1` | Ambil satu tugas | 200 |
| POST | `api.php` | Tambah tugas | 201 |
| PUT | `api.php?id=1` | Ubah tugas | 200 |
| DELETE | `api.php?id=1` | Hapus tugas | 204 |

Contoh body JSON untuk POST dan PUT:

```json
{
    "title": "Tugas Web",
    "description": "Mengerjakan E06",
    "deadline": "2026-11-16",
    "category": "personal"
}
```

`category` diisi `personal` atau `shared`. `deadline` boleh kosong.

## Response Code Error

| Code | Kapan muncul | Endpoint |
|------|--------------|----------|
| 400 | ID tidak valid atau kosong, JSON rusak, data wajib kosong, category atau deadline salah | GET, POST, PUT, DELETE |
| 404 | Tugas tidak ditemukan | GET, PUT, DELETE |
| 405 | Method tidak diizinkan (misalnya PATCH) | api.php |
| 500 | Database bermasalah | Semua |

## File

| File | Isi |
|------|-----|
| `api.php` | REST API (backend CRUD) |
| `api.js` | Memanggil REST API dari halaman |
| `config.php` | Koneksi database, membaca `.env` |
| `.env.example` | Contoh isi `.env` |
| `.htaccess` | Memblokir akses ke `.env` |
