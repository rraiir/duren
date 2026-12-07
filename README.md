# DuREN

**DuREN** adalah aplikasi toko durian utuh yang kami buat dengan **Laravel 13** dan **PostgreSQL**. Pembeli bisa melihat durian, memesan, menawar harga, membayar lewat QRIS, dan memberi ulasan setelah pesanan selesai. Admin mengelola produk, kategori, artikel, pesanan, pengiriman, dan laporan penjualan. Aplikasi juga menyediakan pilihan *ready stock* atau *pre-order*, beberapa alamat untuk pembeli, serta pengecekan pembayaran secara manual.

---

## Lampiran B — Pembagian Peran Anggota Kelompok

Kami mengerjakan proyek ini bertiga. Setiap anggota bertanggung jawab pada bagian yang tercantum di tabel. Pekerjaan mencakup database, proses aplikasi, validasi, tampilan, dan pengujian.

| Nama | NIM | Peran | Master / Transaksi | Bagian yang dikerjakan |
| :--- | :--- | :--- | :--- | :--- |
| **Muhammad Naufal Ammar** | `434251008` | Pengelola Repo & RBAC | `M2`, `T1`, `T2` | Mengelola repository dan Pull Request, menyiapkan RBAC dengan tabel `roles` dan halaman `403`, serta melengkapi seeder. Naufal juga mengerjakan **M2 Kategori Durian** (`CategoryController`) dan relasinya ke `products`, **T1 Keranjang & Checkout** (`DB::transaction`), serta **T2 Tawar Harga**. |
| **Mohamad Rai Valdi Adistian** | `434251005` | Arsitek UI & Infrastruktur | `T3`, `T4` | Menyiapkan Laravel, PostgreSQL, dan Docker Compose; membuat layout Blade (`app`, `public`, `auth`, `@stack`, dan `<x-card>`); serta mengerjakan halaman publik, dashboard Admin dan Pembeli, **T3 Pembayaran & Verifikasi QRIS**, dan **T4 Ongkir & Pengiriman**. |
| **Bakhits Fikri** | `434251011` | Master CRUD, Laporan & QA | `M1`, `M3`, `T5` | Mengerjakan **M1 Durian** dan **M3 Artikel Edukasi**, termasuk CRUD, pencarian, pagination, dan pencegahan penghapusan data yang masih dipakai. Fikri juga mengerjakan **T5 Ulasan Produk**, laporan dengan **Laravel Query Builder** (`join`, `groupBy`, `SUM`), pengujian (`php artisan test`), ERD, dan README ini. |

---

## Tiga Data Master & Lima Transaksi

### 3 Data Master

1. **M1 — Durian (`products` / `ProductController`)**
   - Satu baris produk mewakili satu buah durian fisik yang sudah ditimbang. Admin memilih kategori, lalu memasukkan berat aktual dalam gram.
   - Harga buah dihitung otomatis dengan rumus `tarif per kg × berat gram ÷ 1.000`, dibulatkan ke rupiah terdekat. Produk menyimpan tarif per kg sebagai snapshot dan jumlah stoknya satu buah.
   - Produk terhubung ke kategori lewat relasi `belongsTo`, serta ke `OrderItem`, `CartItem`, dan `Review` lewat relasi `hasMany`. Admin dapat mengelola, mencari, dan memfilter produk. Produk yang sudah masuk pesanan tidak dapat diubah; produk yang masih terikat keranjang atau pesanan tidak dapat dihapus.
   - Produk lama harus ditimbang dan disimpan ulang oleh admin sebelum bisa dijual. Sistem menyembunyikan produk lama yang beratnya belum dikonfirmasi.
2. **M2 — Kategori Durian (`categories` / `CategoryController`)**
   - Kategori mewakili jenis durian dan menyimpan tarif harga per kg. Admin mengatur tarif satu kali untuk tiap jenis.
   - Satu kategori memiliki banyak buah melalui relasi `hasMany` ke `Product` (`products`). Perubahan tarif memperbarui harga buah terkonfirmasi yang belum masuk pesanan; harga pesanan yang sudah dibuat tetap memakai snapshot transaksi.
   - Sistem membuat `slug` unik secara otomatis. Kategori dapat dicari dan dikelola lewat halaman admin. Kategori yang masih dipakai produk tidak dapat dihapus.
3. **M3 — Artikel Edukasi (`articles` / `ArticleController`)**
   - Admin bisa menambah, melihat, mengubah, dan menghapus artikel melalui resource controller (`index`, `store`, `update`, `destroy`).
   - Artikel dapat memakai gambar sampul yang disimpan di `public/covers`, lalu ditandai sebagai `terbit` atau `draft`. Admin bisa mencari artikel dengan `whereLike()` dan melihat 8 artikel per halaman. Data divalidasi oleh `StoreArticleRequest` dan `UpdateArticleRequest`.

### 5 Transaksi Berbeda

1. **T1 — Keranjang & Checkout (`cart_items`, `orders`, `order_items`, `buyer_addresses` / `OrderController`)**
   - Saat checkout, data pesanan disimpan dalam dua bagian: informasi utama di `orders` dan daftar barang di `order_items`. `DB::transaction()` menyimpan kedua bagian sebagai satu proses, supaya tidak tertinggal setengah jalan jika terjadi kegagalan. `lockForUpdate()` membantu mencegah stok yang sama dipakai bersamaan.
   - Pembeli bisa memilih alamat dari `buyer_addresses`. Jika checkout berhasil, stok produk `ready` berkurang otomatis.
2. **T2 — Tawar Harga / Negosiasi (`orders` / `OrderController`)**
   - Pembeli bisa mengajukan harga dengan potongan maksimal 15%, sesuai batas di `Product::min_negotiation_price`. Admin lalu menyetujui tawaran lewat `approveNegotiation` atau menolaknya lewat `rejectNegotiation`.
   - Tawaran yang disetujui membuat pesanan masuk status `waiting_payment` dengan batas pembayaran 15 menit. Jika ditolak, pesanan menjadi `cancelled` dan stok produk `ready` dikembalikan.
3. **T3 — Pembayaran & Verifikasi QRIS (`orders`, `settings` / `OrderController`)**
   - Pembeli melihat QRIS dari tabel `settings`, lalu mengunggah bukti pembayaran. Bukti bisa diunggah maksimal dua kali.
   - Admin memeriksa bukti melalui `verify`. Jika diterima, status pesanan berubah menjadi `waiting_shipping_fee`. Jika ditolak, status menjadi `payment_rejected` dan alasan penolakan dicatat.
4. **T4 — Ongkir & Pengiriman (`orders` / `OrderController`)**
   - Admin mengonfirmasi pembayaran ongkir lewat `confirmShippingFee`, lalu status pesanan menjadi `processing`. Admin mengisi nama kurir dan nomor resi lewat `updateShipping`, sehingga status berubah menjadi `shipped`.
   - Admin juga bisa membatalkan pesanan lewat `cancelOrder`; stok akan dikembalikan. Setelah paket diterima, pembeli mengonfirmasi pesanan lewat `completeOrder` dan status berubah menjadi `completed`.
5. **T5 — Ulasan Produk (`reviews` / `OrderController`)**
   - Setelah pesanan berstatus `completed`, pembeli bisa memberi rating 1–5 bintang dan menulis ulasan lewat `storeReview`. Ulasan tampil di katalog dan halaman depan.

### Laporan Rekap Penjualan

Admin bisa melihat omzet, jumlah durian terjual, varian terlaris, dan riwayat pesanan di halaman `/admin/laporan`. Laporan dibuat dengan **Laravel Query Builder**, cara Laravel menyusun pencarian dan perhitungan data. Di sini, `join` menggabungkan data dari beberapa tabel, `groupBy` mengelompokkan hasil, dan `SUM` menjumlahkan nilainya.

---

## Entity Relationship Diagram (ERD)

ERD berikut menggambarkan tabel dan hubungan yang dibuat lewat migration di `database/migrations/`.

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

## Lampiran A — Matriks Hak Akses (RBAC)

Keterangan: **C** = menambah data (*Create*), **R** = melihat data (*Read*), **U** = mengubah data (*Update*), dan **D** = menghapus data (*Delete*). Tanda **-** berarti peran tersebut tidak punya akses. `Middleware` memeriksa akses di server; Guest akan diarahkan ke halaman login, sedangkan peran yang tidak berhak mendapat HTTP `403`.

| Fitur / Modul | Guest (Belum login) | Pembeli (`buyer`) | Admin (`admin`) |
| :--- | :--- | :--- | :--- |
| **Akun Pembeli** | C (daftar) | R (miliknya) | R U (kelola akun) |
| **Pengaturan Toko** | - | R (aturan & QRIS) | R U |
| **M1 Durian (Produk)** | R (beranda) | R (katalog & detail aktif) | C R U D |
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

### Opsi A: Menggunakan Docker (Direkomendasikan)
- Docker Desktop (Windows/macOS), atau Docker Engine dan plugin Docker Compose (Linux).
- Port `8080` untuk web dan port `5432` untuk PostgreSQL harus tersedia.

### Opsi B: Lingkungan Lokal Tanpa Docker
- PHP 8.3 atau lebih baru (disarankan PHP 8.4+) dengan ekstensi `pdo_pgsql`, `pgsql`, dan `gd` aktif.
- Composer.
- Node.js dan npm.
- PostgreSQL 16 atau lebih baru, biasanya berjalan di port `5432`.

---

## Cara Instalasi & Menjalankan Aplikasi

### Opsi A: Menggunakan Docker Compose

1. **Siapkan konfigurasi dan aset web:**
   ```bash
   cp .env.example .env
   npm install && npm run build
   ```
   Perintah pertama menyalin contoh konfigurasi ke `.env`. Perintah kedua memasang paket tampilan dan menyiapkan aset agar bisa dipakai aplikasi. Isi `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder.

2. **Bangun dan jalankan seluruh container (`app`, `web`, `db`):**
   ```bash
   docker compose up -d --build
   ```
   Docker Compose menyiapkan container Laravel (`app`), web server (`web`), dan PostgreSQL (`db`).

3. **Siapkan Laravel, database, dan penyimpanan file:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan storage:link
   docker compose exec app php artisan migrate --seed
   docker compose exec app chmod -R 777 storage bootstrap/cache
   ```
   `composer install` memasang paket PHP. `key:generate` membuat kunci aplikasi, `storage:link` menghubungkan folder file publik ke folder penyimpanan Laravel, dan `migrate --seed` membuat tabel serta mengisi data demo. `chmod` memberi akses tulis ke folder penyimpanan dan cache.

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

### Opsi B: Lingkungan Lokal Tanpa Docker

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
   Setelah menyalin `.env.example`, isi `ADMIN_PASSWORD` dan koneksi PostgreSQL sesuai komputer Anda. `key:generate` membuat kunci aplikasi, `storage:link` menghubungkan file publik ke penyimpanan Laravel, dan `migrate --seed` membuat tabel serta mengisi data demo.

3. **Tes dan jalankan aplikasi:**
   ```bash
   php artisan test
   php artisan serve --port=8001
   ```
   Buka `http://localhost:8001` untuk melihat aplikasi.

---

## Akun demo

Isi `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder: `docker compose exec app php artisan migrate --seed` untuk Docker, atau `php artisan migrate --seed` untuk lingkungan lokal.
Seeder otomatis membuat 3 akun, 6 kategori durian, 12 buah contoh yang sudah ditimbang, dan 3 artikel. Berat buah di seeder hanya contoh; admin perlu memasukkan berat hasil timbangan aktual untuk stok nyata. Seeder tidak membuat pesanan demo.

| Peran | Nama | Nomor WhatsApp | Password |
| :--- | :--- | :--- | :--- |
| Admin | Rai Valdi | `0881081111833` | Nilai `ADMIN_PASSWORD` di `.env` |
| Pembeli | Fikri | `088122223333` | `12345678` |
| Pembeli | Naufal | `088222223333` | `123456789` |
