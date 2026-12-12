# Dokumentasi REST API - Klinik Utama Astina CRM

Base URL Lokal: `http://127.0.0.1:8000/api`
Header Wajib: `Accept: application/json`

## 1. Master Data Klinik
| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/dokter` | Mengambil daftar dokter yang berstatus Aktif |
| `GET` | `/api/layanan` | Mengambil daftar layanan klinik yang Tersedia |
| `GET` | `/api/templates` | Mengambil daftar template pesan WhatsApp CRM |

## 2. Manajemen Reservasi Pasien
| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/reservasi` | Menampilkan seluruh data pendaftaran/reservasi pasien |
| `POST` | `/api/reservasi` | Membuat data reservasi pasien baru (otomatis masuk ke notifikasi admin) |
| `PUT` | `/api/reservasi/{id}` | Memperbarui status verifikasi atau jadwal kunjungan pasien |
| `DELETE` | `/api/reservasi/{id}` | Menghapus data reservasi berdasarkan ID |