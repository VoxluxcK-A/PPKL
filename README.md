# PKL Monitoring System

Sistem monitoring untuk siswa Praktik Kerja Lapangan (PKL) yang dibuat dengan Laravel 11.

## Fitur Utama

### 🔐 Multi-Level User Access
- **Super Administrator**: Akses penuh ke semua fitur dan data
- **Administrator**: Mengelola siswa yang disupervisi, membuat tugas, dan laporan perilaku
- **Student**: Absensi, mengerjakan tugas, dan melihat laporan pribadi

### 📊 Dashboard yang Informatif
- **Super Admin**: Overview statistik lengkap, laporan perilaku terbaru, absensi hari ini
- **Admin**: Siswa yang disupervisi, tugas yang dibuat, absensi siswa
- **Student**: Profil, absensi hari ini, tugas, submission, dan laporan perilaku

### ✅ Sistem Absensi
- Check-in dan check-out harian
- Status otomatis (hadir, terlambat, tidak hadir)
- Tracking waktu masuk dan keluar

### 📝 Manajemen Tugas
- Admin dapat membuat tugas untuk siswa
- Siswa dapat submit tugas dengan teks dan file
- Sistem review dan penilaian tugas
- Status tracking (pending, in progress, completed, overdue)

### 📋 Laporan Perilaku
- Kategori: Kedisiplinan, Kerjasama, Inisiatif, dll.
- Rating 1-5 dengan tipe positive/negative/neutral
- Feedback dan catatan tambahan

### 📤 Export Data
- Export data siswa, absensi, tugas, dan laporan perilaku ke CSV
- Khusus untuk Super Administrator

## Instalasi

1. **Clone repository**
   ```bash
   git clone <repository-url>
   cd pkl-monitoring
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Setup database**
   ```bash
   # Edit .env file untuk konfigurasi database
   php artisan migrate:fresh --seed
   ```

5. **Build assets**
   ```bash
   npm run build
   ```

6. **Create storage link**
   ```bash
   php artisan storage:link
   ```

7. **Run server**
   ```bash
   php artisan serve
   ```

## Akun Demo

### Super Administrator
- **Email**: superadmin@pkl.com
- **Password**: superadmin123

### Administrator
- **Email**: admin@pkl.com
- **Password**: admin123

### Student
- **NIS/Email**: 2024001
- **Password**: 2024001 (NIS sebagai password)

## Struktur Database

### Users
- Multi-role system (super_admin, admin, student)
- Relasi dengan roles table

### Students
- Data lengkap siswa PKL
- Relasi dengan supervisor (admin)

### Attendances
- Record absensi harian
- Check-in/check-out time
- Status dan catatan

### Tasks
- Tugas yang diberikan admin ke siswa
- Priority dan due date
- Status tracking

### Task Submissions
- Submission tugas dari siswa
- File upload support
- Review dan scoring system

### Behavior Reports
- Laporan perilaku siswa
- Kategori dan rating system
- Tipe positive/negative/neutral

## Teknologi yang Digunakan

- **Backend**: Laravel 11, PHP 8.2+
- **Frontend**: Blade Templates, Tailwind CSS
- **Database**: SQLite (default), MySQL/PostgreSQL compatible
- **Icons**: Font Awesome
- **Build Tools**: Vite

## Fitur Keamanan

- Role-based access control
- Middleware untuk proteksi route
- Password hashing
- CSRF protection
- Input validation

## Struktur Folder

```
app/
├── Http/Controllers/
│   ├── Auth/LoginController.php
│   ├── DashboardController.php
│   ├── StudentController.php
│   ├── AttendanceController.php
│   ├── TaskController.php
│   ├── BehaviorReportController.php
│   └── ExportController.php
├── Models/
│   ├── User.php
│   ├── Role.php
│   ├── Student.php
│   ├── Attendance.php
│   ├── Task.php
│   ├── TaskSubmission.php
│   └── BehaviorReport.php
└── Http/Middleware/
    └── RoleMiddleware.php

resources/views/
├── layouts/app.blade.php
├── auth/login.blade.php
├── dashboard/
├── students/
├── tasks/
├── attendances/
└── behavior-reports/
```

## Kontribusi

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## License

Project ini menggunakan MIT License.

## Support

Untuk pertanyaan atau dukungan, silakan buat issue di repository ini.