# Sistem Manajemen Restoran RODHENA

Aplikasi web manajemen restoran yang komprehensif dengan sistem pemesanan customer, kasir, dan administrasi lengkap.

## 📋 Daftar Fitur

### 🍽️ Fitur Customer
- **Landing Page Modern**
  - Hero section dengan animasi
  - Tampilan kategori menu
  - Informasi tentang restoran
  - Galeri foto
  - Section testimoni

- **Menu Ordering**
  - Browse menu berdasarkan kategori
  - Filter dan pencarian menu
  - Detail menu dengan gambar
  - Keranjang belanja (cart)
  - Input nomor meja manual
  - Pilihan metode pembayaran (Cash, Card, E-Wallet, Bank Transfer)
  - Validasi ketersediaan meja otomatis

- **Order Tracking**
  - Status pesanan real-time
  - Riwayat pesanan
  - Detail order lengkap

### 💰 Fitur Kasir
- **Dashboard Kasir**
  - Statistik pesanan hari ini
  - Daftar pesanan menunggu pembayaran
  - Pembayaran terbaru
  - Real-time update pesanan baru

- **Sistem Pembayaran**
  - Konfirmasi detail pesanan
  - Kalkulator pembayaran otomatis
  - Input uang dibayar
  - Perhitungan kembalian otomatis
  - Tombol shortcut nominal (50k, 100k, 200k, 500k, Uang Pas)
  - Validasi uang kurang/pas/lebih
  - Catatan pembayaran
  - Print struk pembayaran

- **Manajemen Pesanan**
  - Lihat daftar semua pesanan
  - Filter pesanan berdasarkan status
  - Detail pesanan lengkap
  - Proses pembayaran
  - Real-time notification pesanan baru (suara & browser notification)

- **Laporan**
  - Laporan penjualan harian
  - Export laporan ke Excel/PDF

### 👨‍💼 Fitur Admin
- **Dashboard Admin**
  - Statistik kategori, menu, meja, pesanan
  - Chart pendapatan 7 hari terakhir
  - Pesanan terbaru
  - Pembayaran terbaru
  - Real-time update dengan notifikasi

- **Manajemen Kategori**
  - CRUD kategori menu
  - Deskripsi kategori
  - Status aktif/non-aktif

- **Manajemen Menu**
  - CRUD menu makanan/minuman
  - Upload gambar menu
  - Set harga dan kategori
  - Status ketersediaan
  - Deskripsi menu

- **Manajemen Meja**
  - CRUD meja restoran
  - Set kapasitas meja
  - Status meja (Available/Occupied)
  - QR Code per meja

- **Manajemen User**
  - CRUD user (Admin & Kasir)
  - Set role dan permissions
  - Validasi email domain
  - Password management

- **Manajemen Pesanan**
  - Lihat semua pesanan
  - Filter berdasarkan status & tanggal
  - Detail pesanan
  - Update status pesanan
  - Cancel pesanan
  - Real-time monitoring

- **Laporan & Analitik**
  - Laporan penjualan harian/bulanan/tahunan
  - Filter berdasarkan tanggal
  - Statistik top menu
  - Export laporan (Excel & PDF)
  - Chart visualisasi pendapatan

### 🔐 Fitur Autentikasi & Otorisasi
- Login multi-role (Admin, Kasir, Customer)
- Registrasi customer
- Role-based access control (RBAC)
- Validasi email domain untuk staff
- Session management
- Logout

### 🧾 Fitur Print & Export
- **Print Struk Pembayaran**
  - Format thermal printer (80mm)
  - Detail pesanan lengkap
  - Info pembayaran (uang dibayar & kembalian)
  - QR Code (optional)
  - Timestamp

- **Export Laporan**
  - Excel (.xlsx)
  - PDF
  - Filter custom date range

### 🔔 Fitur Real-time
- Auto-refresh pesanan baru di dashboard
- Browser notification pesanan masuk
- Sound notification
- Live indicator status
- Ajax polling setiap 10 detik

## 🛠️ Teknologi yang Digunakan

### Backend
- **Framework:** Laravel 11.x
- **PHP:** 8.2+
- **Database:** MySQL 8.0
- **ORM:** Eloquent
- **Authentication:** Laravel Breeze
- **Validation:** Laravel Form Request

### Frontend
- **Template Engine:** Blade
- **CSS Framework:** Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **JavaScript:** Vanilla JS + jQuery
- **Charts:** Chart.js
- **Real-time:** Ajax Polling

### Libraries & Packages
- **Export Excel:** Maatwebsite/Laravel-Excel
- **PDF Generator:** DomPDF / Laravel-DomPDF
- **Image Processing:** Intervention Image (optional)
- **QR Code:** Simple QR Code

### Development Tools
- **Dependency Manager:** Composer & NPM
- **Version Control:** Git
- **Code Editor:** VS Code / PHPStorm
- **Database Tool:** phpMyAdmin / MySQL Workbench
- **API Testing:** Postman (optional)

### Deployment
- **Web Server:** Apache / Nginx
- **Process Manager:** PHP-FPM
- **Environment:** Linux / Windows
- **Hosting:** VPS / Shared Hosting

## 📦 Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js & NPM (untuk compile assets)
- Web Server (Apache/Nginx)

### Langkah Instalasi

1. **Clone Repository**
```bash
git clone <repository-url>
cd manajemen-restoran
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database**
Edit file `.env` dan sesuaikan dengan database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=manajemen_restoran
DB_USERNAME=root
DB_PASSWORD=
```

5. **Migrasi Database**
```bash
php artisan migrate
```

6. **Seed Data Default**
```bash
php artisan db:seed --class=DefaultUsersSeeder
```

7. **Storage Link**
```bash
php artisan storage:link
```

8. **Compile Assets**
```bash
npm run dev
# atau untuk production
npm run build
```

9. **Jalankan Server**
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 👤 Default Users

Setelah menjalankan seeder, Anda dapat login dengan:

**Admin:**
- Email: `admin@rodhena.com`
- Password: `password`

**Kasir:**
- Email: `kasir@rodhena.com`
- Password: `password`

**Customer:**
- Registrasi sendiri melalui halaman customer

## 📱 Struktur Aplikasi

```
manajemen-restoran/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Customer/
│   │   │   │   └── OrderController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── KasirDashboardController.php
│   │   │   ├── MenuController.php
│   │   │   ├── OrderController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── ReportController.php
│   │   │   ├── TableController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Menu.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Payment.php
│   │   ├── Table.php
│   │   └── User.php
│   └── ...
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── auth/
│       ├── categories/
│       ├── customer/
│       ├── kasir/
│       ├── layouts/
│       ├── menus/
│       ├── orders/
│       ├── payments/
│       ├── reports/
│       ├── tables/
│       └── users/
├── routes/
│   └── web.php
└── public/
    ├── images/
    └── ...
```

## 🔒 Role & Permissions

### Admin
- Full access ke semua fitur
- Manage kategori, menu, meja
- Manage users
- Lihat semua laporan
- Manage pesanan

### Kasir
- Dashboard kasir
- Proses pembayaran
- Lihat pesanan
- Lihat laporan (read-only)

### Customer
- Browse menu
- Buat pesanan
- Track pesanan sendiri
- Lihat riwayat pesanan

## 🎨 Fitur UI/UX

- **Responsive Design** - Mobile, tablet, dan desktop friendly
- **Modern Interface** - Clean dan intuitive
- **Dark Sidebar** - Professional look untuk admin panel
- **Animated Elements** - Smooth transitions dan effects
- **Color-coded Status** - Visual indicators yang jelas
- **Real-time Updates** - Auto-refresh tanpa reload page
- **Toast Notifications** - Feedback untuk setiap action
- **Loading States** - Spinner dan skeleton screens
- **Print-friendly** - Optimized untuk print struk

## 📊 Database Schema

### Tables
- `users` - Data user (admin, kasir, customer)
- `categories` - Kategori menu
- `menus` - Daftar menu makanan/minuman
- `tables` - Data meja restoran
- `orders` - Data pesanan
- `order_items` - Detail item pesanan
- `payments` - Data pembayaran
- `password_reset_tokens` - Token reset password
- `sessions` - Session management

## 🚀 Fitur Yang Akan Datang

- [ ] Integrasi payment gateway (Midtrans, Xendit)
- [ ] Mobile app (Flutter/React Native)
- [ ] WhatsApp notification
- [ ] Email notification
- [ ] Booking/reservation system
- [ ] Loyalty program & membership
- [ ] Kitchen display system (KDS)
- [ ] Multi-branch support
- [ ] Inventory management
- [ ] Employee management & attendance
- [ ] Customer feedback & rating
- [ ] Promo & discount management

## 📝 License

Aplikasi ini dibuat untuk keperluan pendidikan dan komersial.

## 👨‍💻 Developer

Dikembangkan dengan ❤️ menggunakan Laravel & Bootstrap

---

**RODHENA** - Sistem Manajemen Restoran Modern
