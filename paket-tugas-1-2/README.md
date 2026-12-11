# Tugas 1 & 2 Pemrograman Web Service

Nama: <ISI NAMA LENGKAP>
NIM : <ISI NIM LENGKAP>

## Perhitungan nomor provinsi
Dua digit terakhir NIM = 79
79 mod 38 = 3
Nomor provinsi = 3 + 1 = 4 (Riau, kode 14)

## Endpoint City
| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar kota (10 per halaman, urut code) |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /api/cities/{city} | Detail kota beserta province |
| POST | /api/cities | Tambah kota |
| PUT/PATCH | /api/cities/{city} | Ubah kota |
| DELETE | /api/cities/{city} | Hapus kota (409 jika masih punya kecamatan) |

## Endpoint District
| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar kecamatan (10 per halaman, urut code) |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /api/districts/{district} | Detail kecamatan beserta city |
| POST | /api/districts | Tambah kecamatan |
| PUT/PATCH | /api/districts/{district} | Ubah kecamatan |
| DELETE | /api/districts/{district} | Hapus kecamatan |
