# F1 Ticket Booking 🏎️

Dashboard admin untuk **pemesanan tiket Formula 1**: kelola tiket, pelanggan, pesanan, dan laporan penjualan. Dibangun dengan **PHP + MySQL** dan **Tailwind CSS**.

## Fitur

| Halaman | Fungsi |
|---|---|
| `index.php` | Dashboard ringkasan |
| `tickets.php` | Kelola kategori & stok tiket |
| `customers.php` | Data pelanggan & membership (Regular / Loyalty / VIP) |
| `orders.php` | Pemesanan tiket |
| `reports.php` | Laporan penjualan |

File `*.html` adalah prototipe UI statis; versi yang terhubung ke database ada di `*.php`.

## Stack

- PHP 8 (`mysqli`, `strict_types`)
- MySQL / MariaDB
- Tailwind CSS 3 (build via PostCSS)

## Struktur

```
config/database.php   koneksi database
includes/             header, sidebar, footer, helper, alert
src/styles.css        sumber Tailwind
dist/styles.css       CSS hasil build (sudah di-commit, siap pakai)
database.sql          skema + data contoh (dummy)
```

## Setup

1. Import database:
   ```bash
   mysql -u root -p < database.sql
   ```
   Nama database: `f1_ticket_booking`.
2. Sesuaikan kredensial di `config/database.php` (default XAMPP: `root`, tanpa password).
3. Jalankan:
   ```bash
   php -S localhost:8000
   ```
   lalu buka `http://localhost:8000`. Atau taruh folder di `htdocs` XAMPP/Laragon.

### Build ulang CSS (opsional)

```bash
npm install
npm run build:css    # atau: npm run watch:css
```

## Catatan

- Seluruh data pelanggan di `database.sql` adalah **data dummy** (`@example.com`).
- Ganti kredensial default sebelum deploy ke server publik.
- Proyek pembelajaran; tidak berafiliasi dengan Formula 1 atau FIA.
