# Dokumentasi Sistem Laundry Digital (Laravel 10)

## 1. Deskripsi Sistem
Project ini adalah **Sistem Manajemen Laundry Digital** berbasis web yang dibangun menggunakan Framework **Laravel 10**. Sistem ini dirancang untuk memodernisasi operasional bisnis laundry dengan fitur pemesanan online, pelacakan real-time, dan manajemen order yang efisien.

### Fitur Utama:
*   **Landing Page Modern**: Halaman depan informatif dengan daftar harga dan layanan.
*   **Role-Based Access**: Sistem login terpisah untuk **Admin** dan **Customer**.
*   **Pemesanan Cerdas**: Customer dapat memilih kategori (CKS/CK/SS) dan kecepatan layanan (Reguler/Express).
*   **Smart Admin Weighing**: Admin menimbang pakaian dan sistem otomatis mendeteksi paket yang dipilih customer untuk penetapan harga yang akurat.
*   **Real-time Tracking**: Customer dapat memantau status cucian (Pending -> Jemput -> Cuci -> Selesai) secara real-time.
*   **WhatsApp Invoice**: Admin dapat mengirimkan tagihan detail langsung ke WhatsApp customer dengan satu klik.

---

## 2. Spesifikasi Teknis
*   **Framework**: Laravel 10.x
*   **Bahasa Pemrograman**: PHP 8.1+
*   **Database**: MySQL
*   **Frontend**: Blade Templating, Bootstrap 5, FontAwesome, Chart.js
*   **Server**: Apache/Nginx (via XAMPP/Laragon)
*   **Fitur Tambahan**: AJAX Polling, Role Middleware, Database Seeding.

---

## 3. Alur Kerja Sistem (System Flow)
Berikut adalah alur lengkap dari pemesanan hingga penyelesaian:

### A. Sisi Customer (Pelanggan)
1.  **Registrasi/Login**: Customer membuat akun baru atau login.
2.  **Buat Pesanan**:
    *   Mengisi alamat penjemputan.
    *   Memilih **Kategori Layanan** (Cuci Komplit, Cuci Kering, atau Setrika).
    *   Memilih **Paket Kecepatan** (Reguler 2-4 Hari atau Express Kilat).
3.  **Tracking Order**:
    *   Setelah order dibuat, status awal adalah `Pending`.
    *   Customer memantau timeline di halaman Tracking.

### B. Sisi Admin (Pengelola)
1.  **Terima Order**: Admin melihat order baru di Dashboard.
2.  **Penjemputan & Penimbangan**:
    *   Kurir menjemput barang.
    *   Admin membuka detail order. Sistem **otomatis mendeteksi paket** pilihan customer (misal: *CKS Express <6 Jam*).
    *   Admin menimbang barang dan memasukkan berat (kg).
    *   Klik **Simpan & Hitung Total**. Harga dihitung otomatis.
3.  **Kirim Invoice**:
    *   Admin klik tombol **"Kirim Invoice WhatsApp"**.
    *   Pesan otomatis terbuat berisi detail item, total harga, dan nomor rekening.
4.  **Proses Pencucian**:
    *   Admin mengupdate status secara bertahap: `Washing` -> `Drying` -> `Ironing` -> `Packing`.
    *   Setiap update status langsung muncul di HP Customer secara real-time.
5.  **Pengantaran & Selesai**:
    *   Status diubah menjadi `Delivering` -> `Completed`.
    *   Pembayaran ditandai sebagai `Paid`.

---

## 4. Panduan Instalasi (Installation Guide)
Ikuti langkah ini untuk menginstal project di laptop/komputer baru.

### Persyaratan Sistem:
*   PHP >= 8.1
*   Composer
*   MySQL (via XAMPP atau Laragon)
*   Node.js & NPM (Opsional, untuk compile asset jika ada perubahan CSS/JS)

### Langkah-langkah Instalasi:

#### 1. Clone atau Copy Project
Copy folder project ini ke direktori web server Anda (misal: `C:\xampp\htdocs\laundry-delivery`).

#### 2. Install Dependensi PHP
Buka terminal (Command Prompt/PowerShell) di dalam folder project, lalu jalankan:
```bash
composer install
```

#### 3. Konfigurasi Environment (.env)
*   Salin file `.env.example` dan ubah namanya menjadi `.env`.
*   Buka file `.env` dan sesuaikan pengaturan database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db  <-- Pastikan nama database ini sama
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Generate Application Key
Jalankan perintah berikut untuk membuat kunci enkripsi aplikasi:
```bash
php artisan key:generate
```

#### 5. Buat Database
Buka phpMyAdmin (http://localhost/phpmyadmin) atau database manager Anda, lalu buat database baru dengan nama sesuai di .env (contoh: `laundry_db`).

#### 6. Migrasi & Seeding Data
Jalankan perintah ini untuk membuat tabel dan mengisi data awal (akun Admin & Layanan):
```bash
php artisan migrate:fresh --seed
```
*Perintah ini akan membuat user default:*
*   **Admin**: `admin@laundry.com` / `password`
*   **Customer**: `customer@laundry.com` / `password`
*   **Layanan**: Mengisi daftar harga CKS, CK, SS lengkap.

#### 7. Jalankan Server
Jalankan server lokal Laravel:
```bash
php artisan serve
```
Akses aplikasi di browser melalui: `http://127.0.0.1:8000`

---

## 5. Struktur Folder Penting
*   `app/Http/Controllers`: Logika backend (AdminController, CustomerController).
*   `app/Models`: Model database (Order, User, LaundryService).
*   `database/migrations`: Struktur tabel database.
*   `database/seeders`: Data awal (Layanan, User).
*   `resources/views`: Tampilan antarmuka (Blade Templates).
    *   `admin/`: View khusus admin.
    *   `customer/`: View dashboard customer.
    *   `landing.blade.php`: Halaman depan utama.
*   `routes/web.php`: Definisi jalur URL aplikasi.

---

## 6. Pengembangan Selanjutnya (Future Roadmap)
*   Integrasi Payment Gateway (Midtrans/Xendit) untuk pembayaran otomatis.
*   Notifikasi Email otomatis.
*   Fitur Absensi Karyawan.
*   Laporan Keuangan Bulanan (Export PDF/Excel).
