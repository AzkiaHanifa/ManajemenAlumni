# Sistem Informasi Manajemen Alumni Sekolah (SIM Alumni)

## Deskripsi Proyek

Sistem Informasi Manajemen Alumni Sekolah (SIM Alumni) merupakan aplikasi berbasis web yang bertujuan untuk mendigitalisasi proses pengelolaan data lulusan sekolah. Sistem ini memudahkan sekolah dalam melakukan tracer study, mengelola data alumni, memberikan layanan administrasi secara online, serta menyediakan media komunikasi antara sekolah dan alumni.

Proyek ini dikembangkan menggunakan:

- Laravel 12
- PHP 8.3+
- MySQL
- Bootstrap 5
- Laravel Breeze
- Spatie Permission
- Chart.js
- Laravel Excel
- DomPDF

---

# Tujuan

- Digitalisasi pengelolaan data alumni
- Mempermudah tracer study
- Menyediakan layanan legalisir online
- Menjadi pusat informasi alumni
- Membantu proses akreditasi sekolah
- Menyediakan dashboard statistik alumni

---

# Target Pengguna

## Administrator

Mengelola seluruh sistem.

## Operator Sekolah

Mengelola data alumni dan layanan administrasi.

## Kepala Sekolah

Melihat laporan dan dashboard.

## Alumni

Mengelola profil pribadi dan menggunakan seluruh layanan alumni.

---

# Modul Sistem

## 1. Authentication

### Fitur

- Login
- Register Alumni
- Logout
- Forgot Password
- Reset Password
- Email Verification

Role:

- Admin
- Operator
- Kepala Sekolah
- Alumni

---

## 2. Dashboard

### Admin

- Total Alumni
- Total Angkatan
- Total Tracer Study
- Total Permohonan Legalisir
- Grafik Alumni
- Grafik Status Alumni

### Operator

- Data menunggu validasi
- Permohonan legalisir
- Statistik sederhana

### Kepala Sekolah

- Dashboard statistik
- Grafik
- Laporan

### Alumni

- Profil
- Status Tracer Study
- Riwayat Legalisir
- Lowongan Kerja
- Berita

---

## 3. Master Data

### Jurusan

CRUD

### Angkatan

CRUD

### Kelas

CRUD

---

## 4. Manajemen Alumni

### Admin

- Tambah Alumni
- Edit Alumni
- Hapus Alumni
- Import Excel
- Export Excel
- Export PDF

### Alumni

- Update Profil
- Upload Foto
- Update Pendidikan
- Update Pekerjaan
- Upload Dokumen

---

## 5. Tracer Study

### Pengisian

- Status Saat Ini
- Kuliah
- Bekerja
- Wirausaha
- Belum Bekerja

Jika Kuliah

- Universitas
- Fakultas
- Jurusan
- Kota

Jika Bekerja

- Perusahaan
- Jabatan
- Gaji
- Kota
- Tahun Masuk

Jika Wirausaha

- Nama Usaha
- Bidang
- Lama Usaha

### Admin

- Melihat hasil
- Statistik
- Export

---

## 6. Portal Karir

Operator dapat:

- Tambah Lowongan
- Edit
- Hapus

Alumni dapat:

- Melihat Lowongan
- Filter
- Search

---

## 7. Berita

CRUD Berita

Kategori

- Sekolah
- Alumni
- Event
- Beasiswa

---

## 8. Prestasi Alumni

CRUD

Data

- Nama Alumni
- Judul Prestasi
- Deskripsi
- Foto
- Tahun

Ditampilkan pada Landing Page.

---

## 9. Legalisir Online

Workflow

Alumni

↓

Mengajukan Permohonan

↓

Upload Scan Ijazah

↓

Operator Memverifikasi

↓

Diproses

↓

Selesai

↓

Notifikasi

Status

- Menunggu
- Diproses
- Ditolak
- Selesai

---

## 10. Dashboard Statistik

Grafik

- Alumni per Angkatan
- Alumni per Jurusan
- Alumni Bekerja
- Alumni Kuliah
- Alumni Wirausaha
- Persebaran Kota
- Tracer Study

Menggunakan Chart.js

---

## 11. Laporan

Export

- PDF
- Excel

Jenis

- Data Alumni
- Tracer Study
- Legalisir
- Lowongan
- Statistik

---

## 12. Notifikasi

Email

- Registrasi
- Permohonan Legalisir
- Status Legalisir
- Reminder Tracer Study

---

## 13. Audit Log

Mencatat

- Login
- Update Data
- Delete
- Create

---

# Database

## users

- id
- name
- email
- password
- role

---

## alumni

- id
- user_id
- nis
- nisn
- nama
- jurusan_id
- angkatan_id
- alamat
- no_hp
- foto

---

## jurusan

- id
- nama

---

## angkatan

- id
- tahun

---

## tracer_studies

- id
- alumni_id
- status
- universitas
- jurusan
- perusahaan
- jabatan
- gaji
- kota

---

## jobs

- id
- perusahaan
- posisi
- deskripsi
- deadline

---

## legalization_requests

- id
- alumni_id
- jumlah
- file
- status
- catatan

---

## achievements

- id
- alumni_id
- judul
- deskripsi
- foto

---

## news

- id
- judul
- isi
- gambar

---

# Struktur Folder

```
app/
├── Models
├── Http
│   ├── Controllers
│   ├── Requests
│   └── Middleware
├── Services
├── Repositories
├── Policies

resources/
├── views
│   ├── admin
│   ├── operator
│   ├── alumni
│   ├── kepala
│   └── layouts

routes/
├── web.php
├── auth.php
```

---

# Roadmap Pengembangan

## Tahap 1

- Install Laravel
- Authentication
- Role Permission
- Layout Dashboard

Estimasi

1 Minggu

---

## Tahap 2

Master Data

- Jurusan
- Angkatan
- Alumni

Estimasi

1 Minggu

---

## Tahap 3

Tracer Study

Estimasi

1 Minggu

---

## Tahap 4

Portal Karir

Estimasi

3 Hari

---

## Tahap 5

Berita

Estimasi

3 Hari

---

## Tahap 6

Legalisir Online

Estimasi

1 Minggu

---

## Tahap 7

Dashboard Statistik

Estimasi

5 Hari

---

## Tahap 8

Export PDF & Excel

Estimasi

3 Hari

---

## Tahap 9

Notifikasi Email

Estimasi

3 Hari

---

## Tahap 10

Testing

- Unit Test
- Feature Test
- UAT

Estimasi

1 Minggu

---

# Fitur Tambahan (Future Development)

- QR Code Verifikasi Legalisir
- REST API
- Mobile App Flutter
- WhatsApp Notification
- Single Sign-On
- Google Login
- Dashboard Akreditasi
- Sistem Kuesioner Kepuasan Alumni
- Forum Diskusi Alumni
- Event Alumni
- Donasi Alumni
- Direktori Alumni
- AI Dashboard untuk analisis tracer study

---

# Prioritas Pengembangan

| Prioritas | Modul | Status |
|-----------|--------|--------|
| ⭐⭐⭐⭐⭐ | Authentication | High |
| ⭐⭐⭐⭐⭐ | Dashboard | High |
| ⭐⭐⭐⭐⭐ | Data Alumni | High |
| ⭐⭐⭐⭐⭐ | Tracer Study | High |
| ⭐⭐⭐⭐ | Legalisir Online | High |
| ⭐⭐⭐⭐ | Portal Karir | Medium |
| ⭐⭐⭐⭐ | Berita | Medium |
| ⭐⭐⭐ | Prestasi Alumni | Medium |
| ⭐⭐⭐ | Dashboard Statistik | Medium |
| ⭐⭐ | Notifikasi | Low |
| ⭐⭐ | Audit Log | Low |
| ⭐ | REST API | Future |
| ⭐ | Mobile App | Future |

---

# Target Hasil Akhir

Aplikasi web yang mampu:

- Mengelola data alumni secara terpusat.
- Memfasilitasi tracer study digital.
- Menyediakan layanan legalisir online.
- Menyediakan portal informasi dan lowongan kerja.
- Menyajikan dashboard statistik untuk pihak sekolah.
- Mendukung kebutuhan akreditasi melalui data alumni yang terintegrasi. 