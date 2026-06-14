# SmartParking Report — React Frontend

Frontend React yang terhubung ke RESTful API SmartParking Report.

## Cara Menjalankan

Cukup buka file `index.html` di browser:

```
http://localhost/smartparking_report/react-frontend/index.html
```

> Tidak perlu npm install atau build apapun. React, ReactDOM, dan Axios
> dimuat langsung via CDN (unpkg.com).

## Fitur

- **Tab Data Laporan** — Menampilkan semua laporan dari API (GET /api/laporan)
- **Tambah Laporan** — Form modal, kirim POST ke API
- **Edit Laporan** — Form modal, kirim PUT ke API  
- **Hapus Laporan** — Konfirmasi modal, kirim DELETE ke API
- **Stat Cards** — Total, Ringan, Sedang, Berat (dihitung dari data API)
- **Tab Info API** — Daftar endpoint + test GET langsung dari browser
- **Status otomatis** — 1–5 kendaraan=Ringan, 6–15=Sedang, >15=Berat

## Endpoint API yang Digunakan

| Method | Endpoint               | Fungsi              |
|--------|------------------------|---------------------|
| GET    | /api/laporan           | Fetch semua laporan |
| GET    | /api/laporan/{id}      | Detail laporan      |
| POST   | /api/laporan           | Tambah laporan      |
| PUT    | /api/laporan/{id}      | Edit laporan        |
| DELETE | /api/laporan/{id}      | Hapus laporan       |
