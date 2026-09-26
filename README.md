# Sistem Informasi Pemesanan Menu & Reservasi Restoran (Kuala Seafood)

Proyek ini adalah implementasi sistem informasi restoran berbasis web untuk studi kasus **Kuala Seafood**. Dikembangkan dengan arsitektur modern menggunakan PHP Laravel, Tailwind CSS, MySQL, dan integrasi QR Code dinamis untuk pemesanan nirkontak langsung dari meja.

---

## 📌 Judul Penelitian Akademik
> **"Rancang Bangun Sistem Informasi Pemesanan Menu dan Reservasi Berbasis Web dengan Implementasi QR Code pada Restoran (Studi Kasus Kuala Seafood)"**

---

## 🛠️ Fitur Utama Aplikasi

### 1. Sistem Autentikasi & Multi-Role (5 Peran)
Sistem memisahkan akses pengguna secara dinamis sesuai perannya masing-masing:
*   **Admin Restoran:** Mengelola menu, kategori, pengaturan resto, pembuatan QR Code meja, pengguna/staf, verifikasi pembayaran, approval reservasi, serta laporan.
*   **Staf Kasir:** Memvalidasi pembayaran tunai/transfer, mengonfirmasi status bayar pesanan, dan mencetak struk transaksi (thermal printer friendly).
*   **Koki/Dapur:** Memantau antrean pesanan aktif secara real-time (First-In, First-Out) dengan pembaruan status memasak.
*   **Pemilik (Owner):** Memantau dashboard keuangan restoran, total transaksi, total reservasi, serta mencetak laporan periodik secara *read-only*.
*   **Pelanggan:** Memesan menu langsung di tempat dengan memindai QR Code, memantau pesanan dapur, mengunggah bukti bayar, dan memesan meja secara online (reservasi).

### 2. Pemesanan Berbasis QR Code
*   Pelanggan memindai QR Code meja untuk mengunci sesi meja makan (`table_id` disimpan di session).
*   Menu yang dipesan secara otomatis terhubung ke nomor meja tersebut saat proses checkout.
*   Transaksi aman dibungkus dalam Database Transaction (`DB::transaction`) untuk menjaga konsistensi data order dan meja.

### 3. Reservasi Anti-Tabrakan Jadwal (Scheduling Buffer)
*   Sistem mencegah booking meja yang sama pada waktu berdekatan dengan menerapkan buffer **2 jam** (`RESERVATION_BUFFER_HOURS = 2`).
*   Query SQL akan memvalidasi agar tidak terjadi overlap reservasi meja yang sama di rentang waktu $T \pm 2$ jam.

### 4. Layout Struk Termal & Cetak Laporan
*   **Cetak Struk:** Cetak struk pembayaran dengan format minimalis lebar 80mm ramah printer termal kasir.
*   **Cetak Laporan:** Halaman cetak laporan penjualan bersih dari elemen dashboard dan sidebar, lengkap dengan tanda tangan persetujuan manajer.

---

## ⚙️ Persyaratan Sistem (Prerequisites)
*   PHP >= 8.2
*   Composer
*   MySQL Database Server
*   Web Browser (Chrome, Firefox, Safari)

---

## 🚀 Panduan Instalasi Projek

1.  **Extract / Unduh Source Code**
    Pastikan semua berkas proyek berada dalam direktori server lokal Anda.

2.  **Salin Berkas Environment**
    Salin file `.env.example` menjadi `.env`:
    ```bash
    cp .env.example .env
    ```

3.  **Sesuaikan Konfigurasi Database di `.env`**
    Buka file `.env` dan sesuaikan koneksi database MySQL Anda:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=web_resto
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Install Dependensi PHP & Generate Application Key**
    Jalankan perintah composer untuk memasang library:
    ```bash
    composer install
    php artisan key:generate
    ```

5.  **Tautkan Penyimpanan Media (Storage Link)**
    Gunakan storage link agar gambar menu yang diunggah dapat diakses dari browser:
    ```bash
    php artisan storage:link
    ```

6.  **Migrasi & Seed Database**
    Rebuild skema database lengkap dan masukkan data demo dengan menjalankan:
    ```bash
    php artisan migrate:fresh --seed
    ```

7.  **Jalankan Server Lokal**
    Mulai server pengembangan Laravel:
    ```bash
    php artisan serve
    ```
    Aplikasi dapat diakses melalui browser di alamat: `http://localhost:8000`

---

## 🔑 Akun Uji Coba Demo (Demo Accounts)

Anda dapat masuk menggunakan akun demo berikut (semua password adalah `password`):

| Peran (Role) | Alamat Email | Password | Kegunaan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@kualaseafood.com` | `password` | Mengelola seluruh master data, QR Code, dan approval sistem. |
| **Kasir** | `cashier@kualaseafood.com` | `password` | Melayani pembayaran dan cetak struk kasir. |
| **Dapur** | `kitchen@kualaseafood.com` | `password` | Mengatur status masakan pesanan masuk dapur. |
| **Pemilik** | `owner@kualaseafood.com` | `password` | Memantau grafik laba rugi dan laporan read-only. |
| **Pelanggan** | `customer@kualaseafood.com` | `password` | Simulasi checkout menu & booking reservasi meja. |

*Catatan: Anda juga dapat membuat akun pelanggan baru lewat tombol **Daftar Akun** di halaman Login.*

---

## 🧪 Pengujian Unit & Fitur (Tests)
Untuk menjalankan semua 21 skenario uji fitur terotomatisasi, jalankan perintah:
```bash
php artisan test
```
Seluruh pengujian dirancang untuk memverifikasi validitas relasi tabel database, alur pemesanan meja QR Code, dan kontrol proteksi middleware hak akses role.
