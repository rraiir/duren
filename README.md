# DuREN

Web penjualan durian utuh dengan manajemen stok ready dan pre-order, tawar harga dengan persetujuan admin, pembayaran QRIS, multi-alamat pembeli, ulasan produk, serta panel administrasi terpadu.

## Kebutuhan Sistem

### Opsi A: Menggunakan Docker (Direkomendasikan)
- Docker Desktop (Windows/macOS) atau Docker Engine + plugin Docker Compose (Linux)
- Port `8080` (web) dan `3307` (database MySQL container) tersedia

### Opsi B: Lingkungan Lokal Tanpa Docker
- PHP 8.4 ke atas (disarankan PHP 8.5)
- Composer
- Node.js & npm
- MySQL / MariaDB (port 3306)

## Cara Menjalankan dengan Docker

1. **Salin berkas lingkungan & bangun aset frontend (jika belum ada):**
   ```bash
   cp .env.example .env
   npm install && npm run build
   ```

2. **Bangun dan jalankan seluruh container (`app`, `web`, `db`):**
   ```bash
   docker compose up -d --build
   ```
   *(Container `db` akan mengimpor `duren_full.sql` secara otomatis pada startup pertama)*

3. **Pasang dependensi PHP dan siapkan izin penyimpanan di dalam container `app`:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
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
   *(Gunakan `docker compose down -v` hanya jika ingin menghapus seluruh data volume database)*

## Cara Menjalankan Secara Lokal

1. **Impor Database:**
   - Impor berkas `duren_full.sql` ke MySQL / MariaDB lokal.

2. **Konfigurasi lingkungan & instal dependensi:**
   ```bash
   cp .env.example .env
   composer install
   npm install && npm run build
   php artisan key:generate
   ```

3. **Jalankan server aplikasi:**
   ```bash
   php artisan serve --port=8001
   ```
   Aplikasi dapat diakses melalui browser di `http://localhost:8001`.
