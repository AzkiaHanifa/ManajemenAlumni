# 🎓 Sistem Manajemen Alumni — Laravel 12

Sistem informasi alumni sekolah lengkap dengan fitur tracer study, legalisir online, portal karir, dan dashboard eksekutif.

---

## 📋 Fitur Lengkap

### Sisi Alumni (Role: `alumni`)
| Halaman | Route | Keterangan |
|---|---|---|
| Landing Page | `/` | Info sekolah, statistik, info karir terbaru |
| Login | `/login` | Autentikasi alumni |
| Registrasi | `/register` | Daftar pakai NISN (verifikasi data sekolah) |
| Dashboard | `/portal/dashboard` | Menu utama semua layanan |
| Tracer Study | `/portal/tracer-study` | Isi/update kuesioner riwayat karir |
| Legalisir | `/portal/legalisir` | Upload berkas & ajukan legalisir |
| Portal Karir | `/portal/karir` | Lowongan kerja, beasiswa, magang |

### Sisi Operator / Admin (Role: `operator` / `admin`)
| Halaman | Route | Keterangan |
|---|---|---|
| Dashboard | `/operator/dashboard` | Notifikasi & statistik masuk |
| Verifikasi Berkas | `/operator/verifikasi` | Setujui/tolak pengajuan legalisir |
| Data Alumni | `/operator/alumni` | CRUD data alumni |
| Manajemen Pengguna | `/operator/pengguna` | Kelola akun & role |
| Posting Karir | `/operator/karir` | Tambah info karir/beasiswa |

### Sisi Pimpinan (Role: `kepala_sekolah`)
| Halaman | Route | Keterangan |
|---|---|---|
| Dashboard Eksekutif | `/pimpinan/dashboard` | Grafik Chart.js real-time (read-only) |
| Laporan | `/pimpinan/laporan` | Unduh/cetak laporan akreditasi |

---

## 🗄️ Struktur Database

```
users           — Kredensial login + role (alumni/operator/admin/kepala_sekolah)
alumnis         — Profil dasar alumni (NISN, tahun lulus, kontak, jurusan)
tracer_studies  — Kuesioner karir: status, instansi, pendapatan, kesesuaian jurusan
legalisir_dokumens — Pengajuan legalisir: file upload, status verifikasi, catatan
lowongan_kerjas — Info karir/beasiswa: tipe, deskripsi, batas pendaftaran
```

---


## 🏷️ Sistem Role (PHP Enum)

Role pengguna diimplementasikan sebagai **PHP Enum** (`App\Enums\Role`) sehingga type-safe dan tidak bisa salah ketik:

```php
enum Role: string {
    case Admin         = 'admin';
    case Operator      = 'operator';
    case Alumni        = 'alumni';
    case KepalaSekolah = 'kepala_sekolah';
}
```

Setiap case memiliki method `label()` (nama ramah) dan `badgeClass()` (CSS class). Di database, kolom `role` disimpan sebagai `ENUM('admin','operator','alumni','kepala_sekolah')` dengan default `alumni`.

---
## ⚙️ Instalasi

### 1. Clone & Install Dependencies
```bash
git clone <repo>
cd alumni-manajemen
composer install
npm install && npm run build
```

### 2. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alumni_manajemen
DB_USERNAME=root
DB_PASSWORD=yourpassword

APP_URL=http://localhost:8000
```

### 3. Migrasi & Seeding
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 4. Jalankan Server
```bash
php artisan serve
```

---

## 👤 Akun Default (setelah seeding)

| Role | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | admin123 |
| Operator | operator@gmail.com | operator123 |
| Kepala Sekolah | kepsek@gmail.com | kepsek123 |
| Alumni (contoh) | alumni@gmail.com | alumni123 |

Alumni mendaftar sendiri via `/register` menggunakan NISN yang sudah ada di database.

---

## 🔒 Sistem Keamanan (RBAC)

Middleware `role` membatasi akses berdasarkan role:
- `role:alumni` → hanya alumni
- `role:admin,operator` → admin & operator
- `role:kepala_sekolah` → hanya pimpinan

Password di-hash dengan `bcrypt`. Data sensitif (kontak, pendapatan) hanya bisa diakses sesuai hak.

---

## ⏰ Backup Otomatis

Backup database dijadwalkan setiap hari pukul 02:00 via Laravel Scheduler:

```bash
# Tambahkan ke crontab server
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

Backup disimpan di `storage/app/backups/`. File lebih dari 7 hari otomatis dihapus.

Jalankan manual:
```bash
php artisan backup:run
```

---

## 🏗️ Teknologi

- **Framework**: Laravel 12 (PHP 8.2+)
- **Database**: MySQL / PostgreSQL
- **Frontend**: Blade Templates + CSS murni (tanpa Tailwind/Bootstrap)
- **Charts**: Chart.js 4.4 (CDN)
- **Storage**: Laravel Storage (local disk)

