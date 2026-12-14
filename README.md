# Salesly POS Kasir

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![Status](https://img.shields.io/badge/status-active-success.svg)]()

> Sistem Point of Sale (POS) dan kasir yang dirancang untuk membantu pencatatan transaksi, pengelolaan stok, dan rekap penjualan secara praktis dan efisien.

---

## Ringkasan Proyek

**Salesly POS Kasir** adalah aplikasi kasir digital yang mempermudah proses operasional penjualan sehari-hari—mulai dari input pesanan pelanggan, penghitungan total dan kembalian, hingga pemantauan data produk dan riwayat transaksi.

---

## Fitur Utama

* **Kasir & Transaksi Cepat:** Pencatatan item belanja, perhitungan otomatis subtotal/diskon/pajak (jika ada), dan kalkulasi kembalian.
* **Manajemen Produk & Stok:** Tambah, ubah, hapus, dan pantau ketersediaan barang.
* **Riwayat & Laporan Penjualan:** Rekap transaksi untuk membantu evaluasi omzet dan aktivitas kasir.
* **Antarmuka Responsif & Bersih:** Mudah digunakan baik saat jam ramai maupun saat pengecekan data.

---

## Tech Stack

Sesuaikan bagian ini dengan teknologi yang kamu gunakan pada proyek Salesly:

* **Frontend / UI:** `[Contoh: React / Vue / HTML5 & Tailwind CSS / Flutter]`
* **Backend / API:** `[Contoh: Node.js / Laravel / Express / Go]`
* **Database:** `[Contoh: PostgreSQL / MySQL / SQLite / MongoDB]`
* **Tools Lain:** `[Contoh: Vite, Docker, Git]`

---

## Tampilan Aplikasi (Screenshots)

Tambahkan tangkapan layar agar repositori lebih menarik secara visual:

| Halaman Kasir | Manajemen Produk | Laporan Penjualan |
| :---: | :---: | :---: |
| `![Halaman Kasir](docs/kasir.png)` | `![Manajemen Produk](docs/produk.png)` | `![Laporan Penjualan](docs/laporan.png)` |

---

## Cara Menjalankan Proyek Secara Lokal

### 1. Clone repositori
```bash
git clone https://github.com/AnandaVillains/salesly-pos.git
cd salesly-pos
composer install
php artisan key:generate
npm install
php artisan serve

### 2. .env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=salesly_db
DB_USERNAME=root
DB_PASSWORD=

