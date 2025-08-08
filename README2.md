# CMS Monitor - Dokumentasi Developer

## Deskripsi
CMS Monitor adalah sistem manajemen proyek berbasis web yang memungkinkan pengguna untuk melacak dan mengelola proyek-proyek, tim yang terlibat, dan status perkembangannya. Sistem ini berbasis web (PHP, MySQL) dan dapat dijalankan secara lokal maupun di server shared hosting.

---

## Prasyarat

### 1. Persyaratan Sistem
- **PHP**: Versi 7.4 atau lebih tinggi
- **MySQL**: Versi 5.7 atau lebih tinggi
- **Web Server**: Apache/Nginx (untuk production) atau PHP built-in server (untuk development)
- **Browser**: Chrome, Firefox, Safari, atau Edge versi terbaru
- **RAM**: Minimal 512MB (untuk development), 1GB+ (untuk production)
- **Storage**: Minimal 100MB ruang kosong

### 2. Persyaratan Software
- **Git**: Untuk cloning repository (opsional)
- **Text Editor**: VS Code, Sublime Text, atau editor lainnya
- **Database Client**: MySQL Workbench, phpMyAdmin, atau client lainnya

---

## Tutorial Instalasi dan Konfigurasi

### 1. Persiapan Awal

#### A. Install Dependencies yang Diperlukan

**Untuk macOS:**
```bash
# Install Homebrew (jika belum ada)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install PHP dan MySQL
brew install php
brew install mysql

# Start MySQL Service
brew services start mysql

# Install Git (jika belum ada)
brew install git
```

**Untuk Ubuntu/Debian Linux:**
```bash
# Update package manager
sudo apt update

# Install PHP, MySQL dan dependencies
sudo apt install php php-mysql php-json php-curl php-mbstring mysql-server

# Start MySQL Service
sudo systemctl start mysql

# Install Git (jika belum ada)
sudo apt install git
```

**Untuk Windows:**
```bash
# Download XAMPP dari https://www.apachefriends.org/
# Install XAMPP yang sudah include PHP, Apache, MySQL

# Atau install components secara terpisah:
# 1. PHP dari https://windows.php.net/
# 2. MySQL dari https://dev.mysql.com/downloads/installer/
# 3. Git dari https://git-scm.com/download/win
```

#### B. Clone/Download Proyek
```bash
# Clone repository
git clone https://github.com/lmugmxpolinema/web_monitor.git
cd web_monitor

# Atau download manual dari ZIP
# Extract file ke folder yang diinginkan
```

#### C. Import Database
1. Buat database baru di MySQL:
```sql
CREATE DATABASE cms_monitor;
```

2. Import struktur database:
```bash
# Menggunakan command line
mysql -u username -p cms_monitor < database.sql

# Atau menggunakan phpMyAdmin:
# 1. Buka phpMyAdmin
# 2. Pilih database cms_monitor
# 3. Klik tab "Import"
# 4. Pilih file database.sql
# 5. Klik "Go"
```

## Struktur Folder & File

```
cmsmonitor/
├── add_project.php          # Halaman tambah proyek baru
├── database.sql            # File SQL untuk struktur database
├── db.php                  # Konfigurasi koneksi database
├── delete_project.php      # Handler untuk menghapus proyek
├── edit_project.php        # Halaman edit proyek
├── index.php              # Halaman utama/dashboard
├── style.css              # File CSS untuk styling
├── user.php               # Manajemen pengguna
└── README2.md             # Dokumentasi ini
```

---

## Alur Program

### 1. Alur Utama Dashboard
1. User mengakses halaman utama melalui `index.php`
2. System melakukan koneksi ke database melalui `db.php`
3. Query untuk mengambil semua data proyek dari tabel `projects`
4. Data ditampilkan dalam bentuk tabel dengan opsi edit dan hapus
5. User dapat menambah proyek baru melalui tombol "Tambah Project"

### 2. Alur Penambahan Proyek
1. User mengklik tombol "Tambah Project"
2. System menampilkan form di `add_project.php`
3. User mengisi informasi proyek:
   - Nama Project
   - Tim Awal dan kontak
   - Tim Lanjutan dan kontak
   - Status project
   - Link Google Drive
4. Data divalidasi di sisi client dan server
5. Jika valid, data disimpan ke database
6. User diredirect ke halaman utama

### 3. Alur Edit Proyek
1. User mengklik tombol "Edit" pada proyek
2. System mengambil data proyek berdasarkan ID
3. Data ditampilkan dalam form di `edit_project.php`
4. User mengubah informasi yang diperlukan
5. Data divalidasi sebelum disimpan
6. Update data di database
7. User diredirect ke halaman utama

### 4. Alur Hapus Proyek
1. User mengklik tombol "Hapus"
2. System menampilkan konfirmasi
3. Jika dikonfirmasi, data dihapus dari database
4. User tetap di halaman utama dengan data terupdate

## Modul yang Digunakan

### 1. Core Modules

#### A. Database Module (`db.php`)
- **Fungsi**: Koneksi dan manajemen database
- **Fitur**:
  - Koneksi ke MySQL
  - Konfigurasi database
  - Error handling

#### B. Project Management Module
- **File**: `add_project.php`, `edit_project.php`, `delete_project.php`
- **Fungsi**: CRUD operasi untuk proyek
- **Fitur**:
  - Form handling
  - Validasi input
  - Database operations
  - File upload (Google Drive link)

#### C. User Interface Module
- **File**: `index.php`, `style.css`
- **Fungsi**: Tampilan dan interaksi user
- **Fitur**:
  - Responsive design
  - Bootstrap integration
  - Dynamic table
  - Form styling

### 2. Supporting Modules

#### A. User Management (`user.php`)
- **Fungsi**: Manajemen pengguna
- **Fitur**:
  - User authentication
  - Session management
  - Access control

#### B. Database Structure (`database.sql`)
- **Fungsi**: Struktur dan initial data
- **Konten**:
  - Table definitions
  - Default data
  - Foreign key relationships

---

## Troubleshooting

### 1. Masalah Database

| Error | Penyebab | Solusi |
|-------|----------|--------|
| Koneksi database gagal | Konfigurasi di `db.php` salah | - Cek username dan password<br>- Verifikasi nama database<br>- Pastikan MySQL berjalan |
| Query error saat edit | SQL syntax atau permission error | - Cek query di `edit_project.php`<br>- Verifikasi hak akses user database<br>- Periksa log error MySQL |
| Data tidak tersimpan | Transaction atau commit error | - Cek error log PHP<br>- Verifikasi query INSERT/UPDATE<br>- Pastikan table exists |
| Duplicate entry | Primary key conflict | - Cek auto_increment<br>- Verifikasi unique constraints<br>- Pastikan ID unik |

### 2. Masalah Form dan Input

| Error | Penyebab | Solusi |
|-------|----------|--------|
| Form tidak bisa disubmit | JavaScript validation error | - Cek console browser<br>- Verifikasi form fields<br>- Pastikan semua required fields terisi |
| Upload file gagal | Permission atau size limit | - Cek folder permission<br>- Sesuaikan upload_max_filesize<br>- Verifikasi form enctype |
| Validasi input gagal | Format input tidak sesuai | - Cek format input<br>- Sesuaikan regex pattern<br>- Tambah error message yang jelas |

### 3. Masalah UI/UX

| Error | Penyebab | Solusi |
|-------|----------|--------|
| CSS tidak ter-load | Path atau file missing | - Cek path di HTML<br>- Verifikasi file exists<br>- Clear browser cache |
| JavaScript error | Syntax atau dependency | - Cek console browser<br>- Verifikasi jQuery loaded<br>- Update script references |
| Responsive design rusak | CSS media query issue | - Cek viewport meta tag<br>- Verifikasi breakpoints<br>- Test di berbagai device |

### 4. Masalah Server

| Error | Penyebab | Solusi |
|-------|----------|--------|
| 500 Internal Server Error | PHP error atau permission | - Cek error log server<br>- Verifikasi file permission<br>- Debug PHP scripts |
| 404 Not Found | File missing atau wrong path | - Cek file exists<br>- Verifikasi URL routing<br>- Pastikan case sensitivity |
| Session error | PHP session configuration | - Cek session path<br>- Verifikasi session timeout<br>- Pastikan cookies enabled |

### 5. Masalah Keamanan

| Error | Penyebab | Solusi |
|-------|----------|--------|
| SQL Injection detected | Input tidak di-sanitize | - Implement prepared statements<br>- Escape semua input<br>- Gunakan parameterized queries |
| CSRF Attack | Token missing/invalid | - Implement CSRF token<br>- Verifikasi token di setiap form<br>- Set secure cookie flags |
| XSS Vulnerability | Output tidak di-escape | - Gunakan htmlspecialchars()<br>- Implement Content Security Policy<br>- Sanitize semua output |
   
   Langkah-langkah import database:
   ```bash
   # Login ke MySQL
   mysql -u username -p
   
   # Buat database baru
   CREATE DATABASE nama_database;
   
   # Keluar dari prompt MySQL
   exit;
   
   # Import struktur database
   mysql -u username -p nama_database < database.sql
   ```

2. **Konfigurasi Database**
   - Buka file `db.php`
   - Sesuaikan pengaturan koneksi database:
     ```php
     $servername = "localhost";
     $username = "username_database";
     $password = "password_database";
     $dbname = "nama_database";
     ```

3. **Deploy ke Server**
   - Upload semua file ke direktori web server
   - Pastikan permission file sudah benar (755 untuk folder, 644 untuk file)
   - Akses melalui browser

---

## Pengembangan

### 1. Menambah Fitur Baru
1. Buat file PHP baru untuk fitur
2. Tambahkan route/link di index
3. Update database jika perlu
4. Test fitur baru

### 2. Modifikasi Database
1. Backup database existing
2. Buat file SQL untuk perubahan
3. Test di development
4. Apply ke production

### 3. Styling
- Edit `style.css` untuk ubah tampilan
- Gunakan Bootstrap classes untuk komponen
- Test responsive design

---

## Keamanan

### 1. Database
- Gunakan prepared statements
- Escape semua input user
- Minimal privileges untuk user database

### 2. File
- Proper file permissions
- Validasi file uploads
- Sanitize semua output

### 3. User Authentication
- Implement session management
- Secure password storage
- CSRF protection

---

## Deployment

### 1. Shared Hosting
1. Upload semua file ke `public_html`
2. Import database
3. Update `db.php` dengan credentials production
4. Test semua fitur

### 2. VPS/Dedicated
1. Setup LAMP stack
2. Clone repository
3. Configure virtual host
4. Setup SSL certificate
5. Import database

---

## Backup & Maintenance

### 1. Database Backup
```bash
# Backup database
mysqldump -u username -p cms_monitor > backup_$(date +%Y%m%d).sql

# Restore dari backup
mysql -u username -p cms_monitor < backup_20250807.sql
```

### 2. File Backup
```bash
# Backup file project
tar -czf cms_monitor_$(date +%Y%m%d).tar.gz /path/to/project

# Restore dari backup
tar -xzf cms_monitor_20250807.tar.gz
```

---

## Support & Kontribusi

### Kontribusi
1. Fork repository
2. Buat branch fitur baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

### Support
- Laporkan issues di GitHub
- Dokumentasi selalu diupdate
- Gunakan Git untuk version control

---

## Changelog

### v1.0.0
- Initial release
- CRUD proyek
- User management
- Basic styling
- Isi semua field yang diperlukan:
  - Nama Project
  - Nama Tim Awal
  - Kontak Tim Awal
  - Nama Tim Lanjutan
  - Kontak Tim Lanjutan
  - Status Project
  - Link Google Drive

### 2. Mengedit Proyek
- Klik tombol "Edit" pada proyek yang ingin diubah
- Update informasi yang diperlukan
- Klik "Update" untuk menyimpan perubahan

### 3. Menghapus Proyek
- Klik tombol "Hapus" pada proyek yang ingin dihapus
- Konfirmasi penghapusan

---

## Struktur Database

Tabel `projects`:
- `id` (Primary Key)
- `project_name` (VARCHAR)
- `initial_team_name` (VARCHAR)
- `initial_team_contact` (VARCHAR)
- `followup_team_name` (VARCHAR)
- `followup_team_contact` (VARCHAR)
- `status_project` (VARCHAR)
- `google_drive_link` (VARCHAR)
- `created_at` (TIMESTAMP)

---

## Troubleshooting

1. **Error Koneksi Database**
   - Periksa konfigurasi di `db.php`
   - Pastikan service MySQL berjalan
   - Verifikasi username dan password database

2. **Error Saat Edit Project**
   - Pastikan ID project valid
   - Periksa permission file dan folder
   - Periksa log error PHP

3. **Tampilan Tidak Sesuai**
   - Pastikan file CSS ter-load dengan benar
   - Periksa koneksi CDN Bootstrap
   - Clear cache browser

---

## Pengembangan Lanjutan

- Menambahkan sistem autentikasi user
- Implementasi role-based access control
- Penambahan fitur upload file
- Implementasi sistem notifikasi
- Penambahan fitur komentar per proyek
- Implementasi sistem backup otomatis

---

## Keamanan

- Semua input user telah di-sanitize menggunakan `mysqli_real_escape_string()`
- Implementasi prepared statements untuk query database
- Validasi input di sisi client dan server
- Proteksi terhadap SQL injection
