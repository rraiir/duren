# DuREN

**DuREN** adalah aplikasi web penjualan durian utuh berbasis **Laravel 13** dan **PostgreSQL** dengan manajemen stok *ready stock* dan *pre-order*, negosiasi/tawar harga dengan persetujuan admin, pembayaran QRIS dengan verifikasi manual, multi-alamat pembeli, konfirmasi ongkos kirim & nomor resi pengiriman, ulasan produk terverifikasi, artikel edukasi, serta panel administrasi dan laporan penjualan terpadu.

---

## Pembagian Peran Anggota Kelompok

Proyek ini dikerjakan oleh 3 anggota kelompok dengan pembagian tanggung jawab pada seluruh lapisan (migration, model, controller, validasi, tampilan Blade, dan pengujian):

| Anggota | Nama | Peran | Master / Transaksi | Bagian yang Dikerjakan |
| :--- | :--- | :--- | :--- | :--- |
| Anggota 1 | **Muhammad Naufal Ammar** | Pengelola Repo & RBAC | `M2`, `T1`, `T2` | Pengelolaan repository & Pull Request, RBAC berbasis tabel `roles` & halaman `403`, seeder lengkap, Master **M2 Kategori Durian** (`CategoryController`) beserta relasi ke `products`, serta transaksi **T1 Keranjang & Checkout** (`DB::transaction`) dan **T2 Tawar Harga**. |
| Anggota 2 | **Mohamad Rai Valdi Adistian** | Arsitek UI & Infrastruktur | `T3`, `T4` | Setup Laravel, PostgreSQL & Docker Compose, layout Blade (`app`, `public`, `auth`, `@stack`, komponen `<x-card>`), halaman publik Guest (`landing`, `artikel`), dashboard Admin & Pembeli, serta transaksi **T3 Pembayaran & Verifikasi QRIS** dan **T4 Ongkir & Pengiriman**. |
| Anggota 3 | **Fikri** (`BakhitsFikri`) | Master CRUD, Laporan & QA | `M1`, `M3`, `T5` | Standarisasi Resource CRUD, pencegahan hapus data terikat transaksi & pagination **M1 Durian** & **M3 Artikel Edukasi**, **T5 Laporan Penjualan** dengan **Laravel Query Builder** (`join`, `groupBy`, `SUM`), pengujian otomatis (`php artisan test`), perancangan ERD, serta dokumentasi `README.md`. |

---

## Tiga Data Master & Lima Transaksi

### 3 Data Master

1. **M1 — Durian (`products` / `ProductController`)**
   - Resource CRUD lengkap (`index`, `store`, `update`, `destroy`) ditambah aksi `toggleStatus`.
   - Berelasi `belongsTo` ke `Category` (`categories`) dan `hasMany` ke `OrderItem`, `CartItem`, dan `Review`.
   - Mendukung filter (`ready`, `preorder`, `inactive`), pencarian `whereLike()`, pagination (`8` per halaman), validasi `StoreProductRequest` / `UpdateProductRequest`, serta **pencegahan penghapusan** jika produk sudah terikat pada `order_items` atau `cart_items`.
2. **M2 — Kategori Durian (`categories` / `CategoryController`)**
   - Resource CRUD lengkap (`index`, `store`, `update`, `destroy`).
   - Berelasi `hasMany` ke `Product` (`products`).
   - Mendukung pembuatan `slug` otomatis yang unik, pencarian `whereLike()` pada nama/slug, pagination (`10` per halaman), validasi `StoreCategoryRequest` / `UpdateCategoryRequest`, serta **pencegahan penghapusan** jika masih digunakan produk.
3. **M3 — Artikel Edukasi (`articles` / `ArticleController`)**
   - Resource CRUD lengkap (`index`, `store`, `update`, `destroy`).
   - Mendukung unggah gambar sampul ke storage `public/covers`, status `terbit` / `draft`, pencarian `whereLike()`, pagination (`8` per halaman), serta validasi `StoreArticleRequest` / `UpdateArticleRequest`.

### 5 Transaksi Berbeda

1. **T1 — Keranjang & Checkout (`cart_items`, `orders`, `order_items`, `buyer_addresses` / `OrderController`)**
   - Transaksi berbentuk *header* (`orders`) dan *detail* (`order_items`) yang dijalankan secara atomik di dalam `DB::transaction()` dengan `lockForUpdate()`.
   - Mendukung pemilihan multi-alamat pembeli (`buyer_addresses`) dan mengurangi stok produk `ready` secara otomatis saat checkout berhasil.
2. **T2 — Tawar Harga / Negosiasi (`orders` / `OrderController`)**
   - Alur status dua peran: **Pembeli** mengajukan penawaran harga (maksimal diskon 15% sesuai `Product::min_negotiation_price`), lalu **Admin** menyetujui (`approveNegotiation` → status `waiting_payment` dengan batas bayar 15 menit) atau menolak (`rejectNegotiation` → status `cancelled` dan stok `ready` dikembalikan).
3. **T3 — Pembayaran & Verifikasi QRIS (`orders`, `settings` / `OrderController`)**
   - Pembeli melakukan pembayaran via gambar QRIS dari tabel `settings` dan mengunggah bukti transfer (maksimal 2 kali unggah).
   - Admin memverifikasi bukti transfer (`verify`): menerima (status menjadi `waiting_shipping_fee`) atau menolak dengan alasan penolakan (`payment_rejected`).
4. **T4 — Ongkir & Pengiriman (`orders` / `OrderController`)**
   - Admin mengonfirmasi pelunasan ongkos kirim terpisah (`confirmShippingFee` → `processing`), mengisi kurir dan nomor resi (`updateShipping` → `shipped`), atau membatalkan pesanan beserta pengembalian stok (`cancelOrder`).
   - Pembeli dapat menyalin nomor resi dan mengonfirmasi paket telah diterima (`completeOrder` → `completed`).
5. **T5 — Ulasan Produk & Laporan Penjualan (`reviews`, `orders`, `order_items`, `products` / `OrderController`, `DashboardController`)**
   - Pembeli memberikan rating 1–5 bintang dan ulasan pada pesanan berstatus `completed` (`storeReview`), yang ditampilkan pada katalog dan halaman depan.
   - Admin memantau rekap omzet, jumlah buah terjual, varian durian terlaris menggunakan **Laravel Query Builder** (`DB::table('order_items')->join('orders', ...)->join('products', ...)->select(..., DB::raw('SUM(...)'))->groupBy(...)`), serta riwayat transaksi berpaginasi pada halaman Laporan (`/admin/laporan`).

---

## Entity Relationship Diagram (ERD)

Struktur basis data PostgreSQL mengikuti seluruh berkas migrasi di `database/migrations/`:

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
        bigint role_id FK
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
        timestamp created_at
        timestamp updated_at
    }

    products {
        bigint id PK
        bigint category_id FK
        varchar name
        varchar size
        integer est_weight_gram
        integer price
        integer stock
        varchar type
        varchar eta_text
        text description
        boolean is_active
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

    roles ||--o{ users : "memiliki"
    users ||--o{ buyer_addresses : "menyimpan"
    categories ||--o{ products : "mengelompokkan"
    users ||--o{ cart_items : "memilih"
    products ||--o{ cart_items : "masuk_ke"
    users ||--o{ orders : "membuat"
    orders ||--|{ order_items : "memuat"
    products ||--o{ order_items : "dipesan_pada"
    orders ||--o| reviews : "diulas_dalam"
    users ||--o{ reviews : "menulis"
    products ||--o{ reviews : "menerima"
```

---

## Matriks Hak Akses (RBAC)

Keterangan: **C** = Create, **R** = Read, **U** = Update, **D** = Delete, **-** = Tidak memiliki akses (ditolak middleware dengan redirect login untuk Guest atau HTTP `403` untuk peran yang tidak berwenang).

| Fitur / Modul | Guest (Belum Login) | Pembeli (`buyer`) | Admin (`admin`) |
| :--- | :--- | :--- | :--- |
| **M1 Durian (Produk)** | R (showcase beranda) | R (katalog & detail aktif) | C R U D (kelola + toggle aktif) |
| **M2 Kategori Durian** | - | - | C R U D |
| **M3 Artikel Edukasi** | R (artikel terbit) | R (artikel terbit) | C R U D (termasuk draft) |
| **Data Pembeli & Pengaturan Toko** | - | R U (profil miliknya) | R U (kelola akun pembeli & settings) |
| **T1 Keranjang & Checkout** | - | C R U D (keranjang & order miliknya) | R (lihat semua pesanan) |
| **T2 Tawar Harga (Negosiasi)** | - | C R (ajukan & pantau miliknya) | R U (setujui / tolak tawaran) |
| **T3 Pembayaran & Verifikasi QRIS** | - | C R (unggah bukti miliknya) | R U (verifikasi terima / tolak bukti) |
| **T4 Ongkir & Pengiriman** | - | R U (lihat resi & konfirmasi selesai miliknya) | R U (konfirmasi ongkir, input kurir/resi, batal) |
| **T5a Ulasan Produk** | R (testimoni beranda) | C R (beri & lihat ulasan miliknya) | R |
| **T5b Laporan Penjualan (Query Builder)** | - | - | R |

---

## Kebutuhan Sistem

### Opsi A: Menggunakan Docker (Direkomendasikan)
- Docker Desktop (Windows/macOS) atau Docker Engine + plugin Docker Compose (Linux)
- Port `8080` (web) dan `5432` (database PostgreSQL container) tersedia

### Opsi B: Lingkungan Lokal Tanpa Docker
- PHP 8.3 ke atas (disarankan PHP 8.4+) dengan ekstensi `pdo_pgsql` dan `pgsql` aktif
- Composer
- Node.js & npm
- PostgreSQL 16+ (port `5432`)

---

## Cara Instalasi & Menjalankan Aplikasi

### Opsi A: Menggunakan Docker Compose

1. **Salin berkas lingkungan, atur akun admin seeder di `.env`, lalu bangun aset frontend:**
   ```bash
   cp .env.example .env
   # Isi ADMIN_PHONE & ADMIN_PASSWORD di file .env (contoh: ADMIN_PHONE=62881081111833)
   npm install && npm run build
   ```

2. **Bangun dan jalankan seluruh container (`app`, `web`, `db`):**
   ```bash
   docker compose up -d --build
   ```

3. **Pasang dependensi PHP, migrasi & seed PostgreSQL, serta siapkan penyimpanan:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan storage:link
   docker compose exec app php artisan migrate --seed
   docker compose exec app chmod -R 777 storage bootstrap/cache
   ```

4. **Jalankan pengujian otomatis & periksa status container:**
   ```bash
   docker compose exec app php artisan test
   docker compose ps
   ```
   Aplikasi dapat diakses melalui browser di `http://localhost:8080`.

5. **Menghentikan & menguji persistensi volume database:**
   ```bash
   docker compose down
   docker compose up -d
   ```
   *(Gunakan `docker compose down -v` hanya jika ingin mereset seluruh volume database PostgreSQL)*

### Opsi B: Lingkungan Lokal Tanpa Docker

1. **Siapkan database PostgreSQL lokal:**
   - Buat database `duren` dan sesuaikan `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, serta `ADMIN_PHONE` & `ADMIN_PASSWORD` di file `.env`.

2. **Konfigurasi lingkungan, instal dependensi, dan jalankan migrasi & seeder:**
   ```bash
   cp .env.example .env
   composer install
   npm install && npm run build
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```

3. **Jalankan pengujian otomatis dan server aplikasi:**
   ```bash
   php artisan test
   php artisan serve --port=8001
   ```
   Aplikasi dapat diakses melalui browser di `http://localhost:8001`.

---

## Daftar Akun Seeder Demo

Setelah menjalankan `php artisan migrate --seed` (atau `migrate:fresh --seed`), akun berikut tersedia untuk pengujian:

| Peran | Nama | Nomor WhatsApp (Login) | Password | Sumber Seeder |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | `rrai` | Sesuai `ADMIN_PHONE` pada `.env` (contoh: `62881081111833`) | Sesuai `ADMIN_PASSWORD` pada `.env` | `AdminSeeder` |
| **Pembeli 1** | `Siti Rahmawati` | `6281234567890` | `pembeli123` | `BuyerSeeder` |
| **Pembeli 2** | `Budi Santoso` | `6285678901234` | `pembeli123` | `BuyerSeeder` |
