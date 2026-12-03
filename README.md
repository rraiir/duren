# DuREN

Web penjualan durian utuh dengan manajemen stok ready dan pre-order, tawar harga dengan persetujuan admin, pembayaran QRIS, multi-alamat pembeli, ulasan produk, serta panel administrasi terpadu.

## Kebutuhan Sistem

### Opsi A: Menggunakan Docker (Direkomendasikan)
- Docker Desktop (Windows/macOS) atau Docker Engine + plugin Docker Compose (Linux)
- Port `8080` (web) dan `5432` (database PostgreSQL container) tersedia

### Opsi B: Lingkungan Lokal Tanpa Docker
- PHP 8.3 ke atas (disarankan PHP 8.4+) dengan ekstensi `pdo_pgsql` dan `pgsql` aktif
- Composer
- Node.js & npm
- PostgreSQL 16+ (port 5432)

## Cara Menjalankan dengan Docker

1. **Salin berkas lingkungan, atur akun admin seeder di `.env`, lalu bangun aset frontend:**
   ```bash
   cp .env.example .env
   # Isi ADMIN_PHONE & ADMIN_PASSWORD di file .env
   npm install && npm run build
   ```

2. **Bangun dan jalankan seluruh container (`app`, `web`, `db`):**
   ```bash
   docker compose up -d --build
   ```

3. **Pasang dependensi PHP, migrasi PostgreSQL, dan siapkan izin penyimpanan:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   docker compose exec app php artisan storage:link
   docker compose exec app chmod -R 777 storage bootstrap/cache
   ```

4. **Periksa status container:**
   ```bash
   docker compose ps
   ```
   Aplikasi dapat diakses melalui browser di `http://localhost:8080`.

5. **Menghentikan & menguji persistensi volume database:**
   ```bash
   docker compose down
   docker compose up -d
   ```
   *(Gunakan `docker compose down -v` hanya jika ingin mereset seluruh volume database PostgreSQL)*

## Cara Menjalankan Secara Lokal

1. **Siapkan database PostgreSQL lokal:**
   - Buat database `duren` dan sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, serta `ADMIN_PHONE` & `ADMIN_PASSWORD` di file `.env`.

2. **Konfigurasi lingkungan, instal dependensi, dan jalankan migrasi:**
   ```bash
   cp .env.example .env
   composer install
   npm install && npm run build
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

3. **Jalankan server aplikasi:**
   ```bash
   php artisan serve --port=8001
   ```
   Aplikasi dapat diakses melalui browser di `http://localhost:8001`.
