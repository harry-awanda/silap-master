# SILAP Master

Project Laravel 12 untuk mengelola biodata dan lifecycle guru/siswa. SILAP utama tetap menjadi aplikasi operasional untuk akun, role, periode akademik, kelas, wali kelas, presensi, pelanggaran, dan laporan.

## Setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve --port=8011
```

Set `MASTER_API_TOKEN` di `.env`, lalu samakan dengan `MASTER_API_TOKEN` pada project SILAP utama.

## Endpoint API

Gunakan bearer token `MASTER_API_TOKEN`.

- `GET /api/v1/health`
- `GET /api/v1/guru?updated_since=2026-07-03T00:00:00+07:00`
- `GET /api/v1/guru/{id}`
- `GET /api/v1/siswa?updated_since=2026-07-03T00:00:00+07:00`
- `GET /api/v1/siswa/{id}`

## Status Lifecycle

Guru:

- `aktif`
- `berhenti`
- `pensiun`

Siswa:

- `aktif`
- `pindahan_masuk`
- `mengundurkan_diri`
- `mutasi_keluar`

SILAP utama membaca status ini lewat sync dan menjaga riwayat transaksi tetap di database SILAP utama.
