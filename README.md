# DuREN

DuREN adalah aplikasi toko durian utuh yang kami buat dengan Laravel 13 dan PostgreSQL. Admin menimbang tiap buah dan mencatat beratnya. Pembeli bisa memilih buah di katalog, langsung pesan dengan harga pas, atau menawar satu buah. Pembeli membayar durian melalui QRIS. Admin mengecek bukti bayar, mengurus ongkir, lalu memasukkan resi.

---

## Lampiran B: Pembagian Peran Anggota Kelompok

| Nama | NIM | Peran | Master / Transaksi | Bagian yang dikerjakan |
| :--- | :--- | :--- | :--- | :--- |
| **Muhammad Naufal Ammar** | `434251008` | Pengelola Repo, RBAC & Deploy | `M2`, `T1`, `T2` | Mengelola repository dan Pull Request, menyiapkan RBAC dengan tabel `roles` dan halaman `403`, serta melengkapi seeder. Naufal juga mengerjakan **M2 Kategori Durian** (`CategoryController`) dan relasinya ke `products`, **T1 Keranjang & Checkout** (`DB::transaction`), **T2 Tawar Harga**, menambah pengujian alur T1/T2 (`CartAndNegotiationTest`), serta menyiapkan konfigurasi produksi (`docker-compose.prod.yml`, Caddy, proxy) dan deploy VPS. |
| **Mohamad Rai Valdi Adistian** | `434251005` | Arsitek UI & Infrastruktur | `T3`, `T4` | Menyiapkan Laravel, PostgreSQL, dan Docker Compose; membuat layout Blade (`app`, `public`, `auth`, `@stack`, dan `<x-card>`); serta mengerjakan halaman publik, dashboard Admin dan Pembeli, **T3 Pembayaran & Verifikasi QRIS**, dan **T4 Ongkir & Pengiriman**. |
| **Bakhits Fikri** | `434251011` | Master CRUD, Laporan & QA | `M1`, `M3`, `T5` | Mengerjakan **M1 Durian** dan **M3 Artikel Edukasi**, termasuk CRUD, pencarian, pagination, dan pencegahan penghapusan data yang masih dipakai. Fikri juga mengerjakan **T5 Ulasan Produk**, laporan dengan **Laravel Query Builder** (`join`, `groupBy`, `SUM`), pengujian (`php artisan test`), ERD, dan README ini. |

---

## Tiga Data Master & Lima Transaksi

### 3 data master

1. **M1 Durian (`products`, `ProductController`)**. Satu baris produk mewakili satu buah. Admin memilih jenis dan memasukkan berat dalam gram. Harga buah dihitung dengan rumus `tarif per kg × berat gram ÷ 1.000`, dibulatkan ke rupiah terdekat. Buah baru masuk dengan stok 1. Admin bisa mencari buah dan memfilter stok tersedia, habis, atau nonaktif.
2. **M2 Kategori Durian (`categories`, `CategoryController`)**. Admin menetapkan tarif per kg untuk tiap jenis. Satu kategori punya banyak buah (`hasMany`). Saat tarif berubah, harga buah terkonfirmasi yang belum masuk pesanan ikut berubah. Harga yang sudah dicatat di pesanan tetap sama.
3. **M3 Artikel (`articles`, `ArticleController`)**. Admin bisa menambah artikel dan gambar sampul, menyimpannya sebagai draf, lalu menerbitkannya. Pengunjung bisa membaca artikel yang sudah terbit.

Ketiga master memakai `Route::resource`, Form Request, pencarian, dan pagination. Kategori yang masih dipakai produk tidak bisa dihapus. Buah yang masih terikat pesanan atau keranjang juga tidak bisa dihapus.

### 5 transaksi

1. **T1 Keranjang dan checkout**. Untuk membeli beberapa buah sejenis, pilih tiap buah lalu masukkan ke keranjang. Pembeli memilih alamat tersimpan atau mengisi alamat baru. Checkout menyimpan pesanan di `orders` dan rincian harga tiap buah di `order_items`. Laravel memakai `DB::transaction()` dan mengunci stok saat menyimpan pesanan.
2. **T2 Tawar harga**. Pembeli bisa menawar satu buah saat pesan langsung. Batas tawar adalah 85% dari harga buah, dibulatkan ke atas ke rupiah. Admin bisa menerima atau menolak. Jika ditolak, stok kembali tersedia.
3. **T3 Pembayaran dan verifikasi QRIS**. Pembeli punya 15 menit untuk mengunggah bukti sejak checkout harga pas atau sejak tawaran diterima. Jika bukti pertama ditolak, pembeli mendapat 15 menit lagi sejak penolakan untuk satu unggahan perbaikan. Bukti tersimpan di disk privat dan hanya bisa dibuka pemilik pesanan atau admin. Jika tenggat lewat, unggahan ditolak. Admin bisa membatalkan pesanan secara manual untuk mengembalikan stok.
4. **T4 Ongkir dan pengiriman**. Setelah menyetujui bukti bayar, admin memberi tahu biaya kirim lewat WhatsApp. Pembeli biasanya punya waktu dua hari untuk membayar ongkir sejak menerima kabar dari admin. Admin menindaklanjuti pesanan untuk mengonfirmasi pembayaran ongkir atau membatalkan pesanan secara manual. Setelah ongkir lunas, admin mencatat kurir dan resi. Pembeli menandai pesanan selesai saat barang tiba.
5. **T5 Ulasan**. Pembeli bisa memberi satu ulasan setelah pesanan selesai. Ulasan dikaitkan ke buah pertama jika pesanan berisi beberapa buah.

### Laporan penjualan

Buka `/admin/laporan` untuk melihat omzet, jumlah buah terjual, varian terlaris, dan riwayat pesanan. Omzet, buah terjual, dan varian terlaris hanya menghitung pesanan selesai. Rekap memakai Query Builder dengan `join`, `groupBy`, dan `SUM`.

---

## Entity Relationship Diagram (ERD)

Migration di `database/migrations/` membuat tabel dan relasi berikut.

```mermaid
erDiagram
    roles {
        bigint id PK
        varchar name UK
        varchar label
        timestamp created_at
        timestamp updated_at
    }

    users {
        bigint id PK
        varchar name
        varchar phone UK
        text address
        varchar password
        bigint role_id FK "nullable"
        boolean is_active
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    buyer_addresses {
        bigint id PK
        bigint user_id FK
        varchar label
        varchar recipient_name
        varchar phone
        text address_line
        boolean is_primary
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        varchar name
        varchar slug UK
        text description
        integer price_per_kg
        timestamp created_at
        timestamp updated_at
    }

    products {
        bigint id PK
        bigint category_id FK "nullable"
        varchar name
        varchar size
        integer est_weight_gram
        integer price
        integer price_per_kg
        integer stock
        varchar type
        varchar eta_text
        text description
        boolean is_active
        boolean is_weight_confirmed
        timestamp created_at
        timestamp updated_at
    }

    articles {
        bigint id PK
        varchar title
        varchar summary
        varchar cover_path
        text body
        boolean is_published
        datetime published_at
        timestamp created_at
        timestamp updated_at
    }

    cart_items {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        smallint quantity
        timestamp created_at
        timestamp updated_at
    }

    orders {
        bigint id PK
        varchar code UK
        bigint user_id FK
        varchar status
        varchar type
        integer total_price
        integer proposed_price
        varchar negotiation_status
        varchar negotiation_note
        text shipping_address
        datetime checkout_at
        datetime pay_deadline
        varchar proof_path
        smallint proof_upload_count
        varchar reject_reason
        datetime verified_at
        datetime terms_accepted_at
        datetime shipping_fee_paid_at
        varchar delivery_method
        varchar courier_name
        varchar tracking_number
        varchar cancel_reason
        datetime completed_at
        timestamp created_at
        timestamp updated_at
    }

    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        smallint quantity
        integer price_at_purchase
        timestamp created_at
        timestamp updated_at
    }

    reviews {
        bigint id PK
        bigint order_id FK
        bigint user_id FK
        bigint product_id FK
        smallint rating
        text comment
        timestamp created_at
        timestamp updated_at
    }

    settings {
        bigint id PK
        varchar qris_image_path
        varchar admin_whatsapp
        text warranty_text
        text shipping_rules_text
        smallint shipping_fee_deadline_days
        timestamp created_at
        timestamp updated_at
    }

    roles o|--o{ users : "memiliki"
    users ||--o{ buyer_addresses : "menyimpan"
    categories o|--o{ products : "mengelompokkan"
    users ||--o{ cart_items : "memilih"
    products ||--o{ cart_items : "masuk_ke"
    users ||--o{ orders : "membuat"
    orders ||--o{ order_items : "memuat"
    products ||--o{ order_items : "dipesan_pada"
    orders ||--o{ reviews : "diulas_dalam"
    users ||--o{ reviews : "menulis"
    products ||--o{ reviews : "menerima"
```

---

## Lampiran A: Matriks Hak Akses (RBAC)

**C** berarti tambah, **R** lihat, **U** ubah, dan **D** hapus. Tanda **-** berarti tidak punya akses. Middleware memeriksa peran di server. Pengunjung yang belum masuk diarahkan ke halaman login. Akses ke area peran lain mendapat HTTP `403`.

| Fitur / Modul | Guest (Belum login) | Pembeli (`buyer`) | Admin (`admin`) |
| :--- | :--- | :--- | :--- |
| **Akun Pembeli** | C (daftar) | R (miliknya) | R U (kelola akun) |
| **Pengaturan Toko** | - | R (aturan & QRIS) | R U |
| **M1 Durian (Produk)** | R (beranda) | R (katalog & detail yang tersedia) | C R U D |
| **M2 Kategori Durian** | - | - | C R U D |
| **M3 Artikel Edukasi** | R (artikel terbit) | R (artikel terbit) | C R U D |
| **T1 Keranjang & Checkout** | - | C R U D (keranjang miliknya); C R (checkout & pesanan miliknya) | R (pesanan) |
| **T2 Tawar Harga** | - | C R (miliknya) | R U |
| **T3 Pembayaran & Verifikasi QRIS** | - | C R (miliknya) | R U |
| **T4 Ongkir & Pengiriman** | - | R U (pesanan miliknya) | R U |
| **T5 Ulasan Produk** | R (ulasan publik) | C R (ulasan miliknya) | R |
| **Laporan Rekap Penjualan** | - | - | R |

---

## Kebutuhan Sistem

### Dengan Docker
- Docker Desktop (Windows/macOS), atau Docker Engine dan plugin Docker Compose (Linux).
- Port `8080` dan `5432` harus tersedia. Siapkan juga Node.js dan npm untuk build aset di komputer.

### Tanpa Docker
- PHP 8.4 ke atas dengan ekstensi `pdo_pgsql`, `pgsql`, dan `gd` aktif.
- Composer.
- Node.js 20 ke atas dan npm.
- PostgreSQL 16 atau lebih baru, biasanya berjalan di port `5432`.

---

## Cara Instalasi & Menjalankan Aplikasi

### Dengan Docker Compose

1. **Siapkan konfigurasi dan aset web:**
   ```bash
   cp .env.example .env
   npm install && npm run build
   ```
   Isi `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder.

2. **Bangun dan jalankan seluruh container (`app`, `web`, `db`):**
   ```bash
   docker compose up -d --build
   ```

3. **Siapkan Laravel, database, dan penyimpanan file:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan storage:link
   docker compose exec app php artisan migrate --seed
   docker compose exec app chmod -R 777 storage bootstrap/cache
   ```
   Perintah ini memasang paket PHP, menyiapkan kunci dan penyimpanan, lalu mengisi data demo.

4. **Jalankan tes dan pastikan container aktif:**
   ```bash
   docker compose exec app php artisan test
   docker compose ps
   ```
   Jika container berjalan, buka aplikasi di `http://localhost:8080`.

5. **Menghentikan dan menjalankan kembali aplikasi:**
   ```bash
   docker compose down
   docker compose up -d
   ```
   Data database tetap tersimpan di volume Docker. Gunakan `docker compose down -v` hanya jika Anda memang ingin menghapus volume dan mengulang database dari awal.

### Tanpa Docker

1. **Buat database PostgreSQL:**
   - Buat database `duren`.

2. **Siapkan konfigurasi, paket, dan data awal:**
   ```bash
   cp .env.example .env
   # Isi ADMIN_PASSWORD dan sesuaikan koneksi database di .env
   composer install
   npm install && npm run build
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```
   Isi `ADMIN_PASSWORD` dan koneksi PostgreSQL setelah menyalin `.env.example`. Jalankan seeder setelah keduanya siap.

3. **Tes dan jalankan aplikasi:**
   ```bash
   php artisan test
   php artisan serve --port=8001
   ```
   Buka `http://localhost:8001` untuk melihat aplikasi.

### Deploy Produksi (Docker Compose + Caddy)

Konfigurasi produksi memakai [docker-compose.prod.yml](docker-compose.prod.yml), [docker/nginx.prod.conf](docker/nginx.prod.conf), [docker/php-uploads.ini](docker/php-uploads.ini), dan contoh [docker/Caddyfile.example](docker/Caddyfile.example). PostgreSQL hanya berjalan di jaringan internal Compose tanpa membuka port `5432`, sedangkan Nginx hanya mendengarkan `127.0.0.1:8080` di belakang Caddy.

1. **Siapkan `.env` produksi di VPS:**
   Salin `.env.example` ke `.env`, lalu isi `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<domain>`, `DB_PASSWORD`, dan `ADMIN_PASSWORD` yang kuat.

2. **Bangun aset dan jalankan container produksi:**
   ```bash
   docker compose -f docker-compose.prod.yml run --rm --no-deps assets
   docker compose -f docker-compose.prod.yml up -d --build
   ```

3. **Pasang dependensi produksi, kunci aplikasi, izin penyimpanan, dan migrasi:**
   ```bash
   docker compose -f docker-compose.prod.yml exec app composer install --no-dev --optimize-autoloader
   docker compose -f docker-compose.prod.yml exec app php artisan key:generate
   docker compose -f docker-compose.prod.yml exec app sh -c "mkdir -p storage/app/public storage/app/private && chown -R www-data:www-data storage bootstrap/cache"
   docker compose -f docker-compose.prod.yml exec app php artisan storage:link
   docker compose -f docker-compose.prod.yml exec app php artisan migrate --force
   ```
   Tambahkan `--seed` pada perintah migrasi hanya saat mengisi database demo baru. Jangan menjalankan `key:generate` ulang pada deploy pembaruan agar sesi dan data terenkripsi tetap valid.

4. **Aktifkan HTTPS dengan Caddy di host VPS:**
   Salin `docker/Caddyfile.example` ke `/etc/caddy/Caddyfile`, ganti `domain.my.id` dengan domain Anda, validasi dengan `sudo caddy validate --config /etc/caddy/Caddyfile`, lalu muat ulang layanan Caddy. Buka port publik `80` dan `443` di firewall (bersama port SSH).

---

## Akun demo

Isi `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder: `docker compose exec app php artisan migrate --seed` untuk Docker, atau `php artisan migrate --seed` untuk lingkungan lokal.
Seeder mengisi 3 akun, 6 kategori durian, 12 buah contoh, dan 3 artikel. Untuk stok toko, masukkan berat hasil timbangan tiap buah. Pesanan dibuat saat demo.

| Peran | Nama | Nomor WhatsApp | Password |
| :--- | :--- | :--- | :--- |
| Admin | Rai Valdi | `0881081111833` | Nilai `ADMIN_PASSWORD` di `.env` |
| Pembeli | Fikri | `088122223333` | `12345678` |
| Pembeli | Naufal | `088222223333` | `123456789` |
