Nama : Yesenia Valencia Wibowo\
NRP : 5025251182

Deskripsi : Web Todo List sebagai Study Planner mahasiswa dengan fitur CRUD Task, pilihan kategori Personal & Shared, deadline, dan Dark Mode dengan ungu as base warna website. Yang dikembangkan di E06 yakni backend CRUD dipindahkan menjadi REST API.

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

`category` diisi `personal` atau `shared`. `deadline` bisa kosong.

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
