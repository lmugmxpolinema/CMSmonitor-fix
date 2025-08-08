# Wifi Coin Dashboard - Dokumentasi Developer

## Deskripsi
Dashboard ini digunakan untuk monitoring status perangkat, penjualan, dan catatan pada jaringan Wifi Coin/JuanFI. Sistem ini berbasis web (HTML, CSS, JS, PHP) dan dapat dijalankan secara lokal maupun di server shared hosting.

---

## Prasyarat

### 1. Persyaratan Sistem
- **PHP**: Versi 7.4 atau lebih tinggi
- **Web Server**: Apache/Nginx (untuk production) atau PHP built-in server (untuk development)
- **Browser**: Chrome, Firefox, Safari, atau Edge versi terbaru
- **RAM**: Minimal 512MB (untuk development), 1GB+ (untuk production)
- **Storage**: Minimal 100MB ruang kosong

### 2. Persyaratan Jaringan
- **Koneksi Internet**: Untuk mengakses API perangkat Wifi Coin
- **Port**: 8000 (untuk development server) atau port standar web (80/443)
- **Firewall**: Pastikan port yang digunakan tidak diblokir

### 3. Persyaratan Software
- **Git**: Untuk cloning repository (opsional)
- **Text Editor**: VS Code, Sublime Text, atau editor lainnya
- **JSON Validator**: Untuk validasi file konfigurasi (opsional)

---

## Tutorial Instalasi dan Konfigurasi

### 1. Persiapan Awal

#### A. Install Dependencies yang Diperlukan

**Untuk macOS:**
```bash
# Install Homebrew (jika belum ada)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install PHP
brew install php

# Install Git (jika belum ada)
brew install git

# Verifikasi instalasi
php --version
git --version
```

**Untuk Ubuntu/Debian Linux:**
```bash
# Update package manager
sudo apt update

# Install PHP dan dependencies
sudo apt install php php-cli php-json php-curl php-mbstring

# Install Git (jika belum ada)
sudo apt install git

# Install Apache (opsional, untuk production)
sudo apt install apache2

# Verifikasi instalasi
php --version
git --version
```

**Untuk Windows:**
```bash
# Download XAMPP dari https://www.apachefriends.org/
# Install XAMPP yang sudah include PHP, Apache, MySQL

# Atau install PHP standalone dari https://windows.php.net/
# Tambahkan PHP ke PATH environment variable

# Install Git dari https://git-scm.com/download/win

# Verifikasi di Command Prompt
php --version
git --version
```

#### B. Clone/Download Proyek
```bash
# Jika menggunakan Git
git clone [URL_REPOSITORY]
cd new-dashboard-Wiko-fix-master

# Atau download manual dari ZIP
# Extract file ke folder yang diinginkan
```

#### C. Verifikasi Struktur File
Pastikan semua file berikut ada dalam folder proyek:
```
new-dashboard-Wiko-fix-master/
├── api-handler.php
├── device-log.php
├── notes-handler.php
├── resetAllStatistic.php
├── data-lokasi.json
├── notes.json
├── device_status.log
├── device_status_last.json
├── api.log
├── index.html
├── log.html
├── detail.html
├── styles.css
├── img/
│   ├── logo_cleon.jpeg
│   └── logo_cleon.png
└── README.md
```

### 2. Konfigurasi Server

#### A. Development Server (Lokal)

**Untuk macOS/Linux:**
```bash
# Masuk ke direktori proyek
cd new-dashboard-Wiko-fix-master

# Jalankan PHP built-in server
php -S localhost:8000

# Atau dengan port custom
php -S localhost:8080

# Untuk menjalankan di background (agar bisa menggunakan terminal lain)
nohup php -S localhost:8000 > server.log 2>&1 &

# Cek apakah server berjalan
ps aux | grep php
```

**Untuk Windows (Command Prompt):**
```cmd
# Masuk ke direktori proyek
cd new-dashboard-Wiko-fix-master

# Jalankan PHP built-in server
php -S localhost:8000

# Atau dengan port custom
php -S localhost:8080
```

**Untuk Windows (PowerShell):**
```powershell
# Masuk ke direktori proyek
cd new-dashboard-Wiko-fix-master

# Jalankan PHP built-in server
php -S localhost:8000
```

#### B. Production Server (Shared Hosting)
1. Upload semua file ke folder `public_html` atau `www`
2. Pastikan permission file dan folder sudah benar:

**Untuk Linux/Unix:**
```bash
# File JSON dan LOG harus bisa dibaca/tulis
chmod 644 *.json
chmod 644 *.log

# File PHP harus bisa dieksekusi
chmod 755 *.php

# Folder harus bisa diakses
chmod 755 img/

# Set ownership (ganti www-data dengan user web server)
chown www-data:www-data *.json *.log *.php
```

**Untuk Windows:**
```cmd
# Set permission melalui File Explorer
# Klik kanan file → Properties → Security → Edit permissions
```

### 3. Konfigurasi Data

#### A. Konfigurasi Lokasi Perangkat
Edit file `data-lokasi.json` untuk menambah/mengubah lokasi:
```json
{
  "id": "ID_UNIK_LOKASI",
  "Nama Site": "Nama Lokasi",
  "Alamat": "Alamat Lengkap",
  "Nama PIC": "Nama Penanggung Jawab",
  "No Telp": "https://wa.me/+6281234567890",
  "WIRElESS/OPTIK": "Single/Multi",
  "SN ONT": "Serial Number ONT",
  "ID PELANGGAN": "ID Pelanggan",
  "IP LINK ONT": "IP Address ONT",
  "IP ROUTER (MIKROTIK)": "IP Router Mikrotik",
  "NOdeMCU": "URL NodeMCU Admin",
  "Maps": "Link Google Maps"
}
```

#### B. Konfigurasi API Perangkat
Edit file `api-handler.php` untuk menambah konfigurasi API:
```php
$locations = [
    [
        "id" => "ID_LOKASI",
        "name" => "Nama Lokasi",
        "alias" => "Alias Lokasi",
        "api_url" => "http://IP_ADDRESS:PORT/admin/api/dashboard?query=TIMESTAMP",
        "api_token" => "TOKEN_API"
    ]
];
```

### 4. Verifikasi Instalasi

#### A. Test Koneksi
1. Buka browser dan akses: `http://localhost:8000/index.html`
2. Pastikan dashboard muncul tanpa error
3. Cek console browser untuk error JavaScript (F12 → Console)
4. Cek file `api.log` untuk error PHP

**Troubleshooting jika server tidak bisa diakses:**
```bash
# Cek apakah port 8000 sudah digunakan
netstat -an | grep 8000

# Cek apakah PHP server berjalan
ps aux | grep php

# Restart server jika perlu
pkill php
php -S localhost:8000
```

#### B. Test Fitur
1. **Dashboard**: Pastikan data perangkat muncul
2. **Log Perangkat**: Klik menu "Log Perangkat"
3. **Detail Lokasi**: Klik nama lokasi di tabel
4. **Catatan**: Test tambah/edit/hapus catatan
5. **Reset Statistik**: Test tombol reset

#### C. Test API Endpoints
```bash
# Test API handler
curl http://localhost:8000/api-handler.php

# Test device log
curl http://localhost:8000/device-log.php

# Test notes handler
curl http://localhost:8000/notes-handler.php
```

### 5. Troubleshooting Instalasi

#### A. PHP Tidak Terinstall
**Error**: `php: command not found`
**Solusi**:
```bash
# macOS
brew install php

# Ubuntu/Debian
sudo apt install php

# CentOS/RHEL
sudo yum install php

# Windows
# Download dari https://windows.php.net/
```

#### B. Port Sudah Digunakan
**Error**: `Address already in use`
**Solusi**:
```bash
# Cek proses yang menggunakan port
lsof -i :8000

# Kill proses tersebut
kill -9 [PID]

# Atau gunakan port lain
php -S localhost:8080
```

#### C. Permission Denied
**Error**: `Permission denied` saat menjalankan PHP
**Solusi**:
```bash
# Berikan permission execute
chmod +x /usr/bin/php

# Atau jalankan dengan sudo (tidak disarankan)
sudo php -S localhost:8000
```

#### D. Dependencies PHP Missing
**Error**: `Class not found` atau `Function not found`
**Solusi**:
```bash
# Install PHP extensions yang diperlukan
# Ubuntu/Debian
sudo apt install php-curl php-json php-mbstring php-xml

# macOS
brew install php@7.4

# Restart web server
sudo systemctl restart apache2  # Linux
sudo apachectl restart          # macOS
```

---

## Alur Program

### 1. Alur Utama Dashboard
1. User mengakses dashboard melalui browser
2. Browser memuat file `index.html`
3. JavaScript menginisialisasi dan memanggil `api-handler.php`
4. `api-handler.php` mengambil data dari semua perangkat Wifi Coin
5. Data dikembalikan dalam format JSON
6. JavaScript mem-parse JSON dan merender tabel dashboard
7. Dashboard menampilkan status perangkat, statistik, dan link detail
8. Auto-refresh setiap 30 detik untuk data real-time

### 2. Alur Monitoring Perangkat
1. `api-handler.php` dipanggil oleh frontend
2. Sistem membaca konfigurasi lokasi dari array `$locations`
3. Loop melalui setiap lokasi perangkat
4. Untuk setiap lokasi, sistem melakukan HTTP request ke API perangkat
5. Memeriksa response dari API perangkat
6. Jika response OK → Status ONLINE, jika gagal → Status OFFLINE
7. Update file `device_status.log` dengan timestamp dan status
8. Menyimpan status terakhir di `device_status_last.json`
9. Mengembalikan data dalam format JSON ke frontend

### 3. Alur Log Perangkat
1. User mengklik menu "Log Perangkat"
2. Browser memuat file `log.html`
3. JavaScript memanggil `device-log.php` untuk mengambil data log
4. `device-log.php` membaca file `device_status.log`
5. Data log di-parse dan diformat untuk tampilan
6. JavaScript merender tabel log dengan pagination
7. Sistem mengupdate waktu relatif (time ago) secara otomatis
8. User dapat clear log melalui tombol "Clear Log"

### 4. Alur Detail Lokasi
1. User mengklik nama lokasi di tabel dashboard
2. Browser memuat file `detail.html`
3. JavaScript mengambil data lokasi dari `data-lokasi.json`
4. Sistem memanggil `api-handler.php` untuk status real-time
5. JavaScript memanggil `notes-handler.php` untuk mengambil catatan
6. Semua data dikombinasikan dan ditampilkan di halaman detail
7. User dapat melakukan CRUD (Create, Read, Update, Delete) catatan
8. Perubahan catatan disimpan melalui `notes-handler.php`

### 5. Alur Reset Statistik
1. User mengklik tombol "Reset All Statistics"
2. JavaScript mengirim konfirmasi ke user
3. Jika dikonfirmasi, sistem memanggil `resetAllStatistic.php`
4. `resetAllStatistic.php` membuat backup data sebelum reset
5. Sistem mereset semua data statistik perangkat
6. Menyimpan log aktivitas reset
7. Mengembalikan response sukses ke frontend
8. Dashboard di-refresh untuk menampilkan data terbaru

### 6. Alur CRUD Catatan
1. User membuka halaman detail lokasi
2. Sistem menampilkan catatan yang sudah ada
3. User dapat menambah catatan baru melalui form
4. JavaScript mengirim data ke `notes-handler.php`
5. `notes-handler.php` memvalidasi dan menyimpan ke `notes.json`
6. User dapat mengedit catatan yang sudah ada
7. User dapat menghapus catatan yang tidak diperlukan
8. Semua perubahan langsung terlihat di halaman detail

---

## Modul yang Digunakan

### 1. Frontend Modules

#### A. Dashboard Module (`index.html`)
- **Fungsi**: Tampilan utama dashboard
- **Teknologi**: HTML5, CSS3, JavaScript (Vanilla)
- **Dependencies**: jQuery 3.6.0
- **Fitur**:
  - Tabel status perangkat real-time
  - Sorting data (nama, total sales, current sales, customer served)
  - Auto-refresh setiap 30 detik
  - Statistik online/offline
  - Link ke detail lokasi

#### B. Log Module (`log.html`)
- **Fungsi**: Menampilkan riwayat status perangkat
- **Teknologi**: HTML5, CSS3, JavaScript
- **Fitur**:
  - Tabel log dengan pagination
  - Waktu relatif (time ago)
  - Clear log functionality
  - Auto-refresh waktu

#### C. Detail Module (`detail.html`)
- **Fungsi**: Menampilkan detail lengkap lokasi
- **Teknologi**: HTML5, CSS3, JavaScript
- **Fitur**:
  - Info lengkap lokasi
  - Status real-time
  - CRUD catatan lokasi
  - Link WhatsApp dan Maps

### 2. Backend Modules

#### A. API Handler (`api-handler.php`)
- **Fungsi**: Backend utama untuk monitoring perangkat
- **Teknologi**: PHP 7.4+
- **Fitur**:
  - Fetch data dari API perangkat Wifi Coin
  - Update log status perangkat
  - Return JSON response
  - Error handling dan logging

#### B. Device Log Handler (`device-log.php`)
- **Fungsi**: Mengelola log status perangkat
- **Teknologi**: PHP
- **Fitur**:
  - GET: Ambil data log
  - POST: Clear log
  - Format log: `YYYY-MM-DD HH:MM:SS DEVICE_NAME STATUS`

#### C. Notes Handler (`notes-handler.php`)
- **Fungsi**: CRUD catatan lokasi
- **Teknologi**: PHP
- **Fitur**:
  - GET: Ambil catatan
  - POST: Tambah catatan
  - PUT: Update catatan
  - DELETE: Hapus catatan

#### D. Reset Statistics (`resetAllStatistic.php`)
- **Fungsi**: Reset statistik perangkat
- **Teknologi**: PHP
- **Fitur**:
  - Reset semua data statistik
  - Backup data sebelum reset
  - Log aktivitas reset

### 3. Data Storage Modules

#### A. Location Data (`data-lokasi.json`)
- **Fungsi**: Database master lokasi
- **Format**: JSON Array
- **Fields**: id, Nama Site, Alamat, PIC, dll.

#### B. Notes Data (`notes.json`)
- **Fungsi**: Database catatan lokasi
- **Format**: JSON Array
- **Fields**: id, location_id, note, timestamp

#### C. Log Files
- **device_status.log**: Log status perangkat
- **device_status_last.json**: Cache status terakhir
- **api.log**: Log aktivitas API

### 4. Styling Module (`styles.css`)
- **Fungsi**: Styling seluruh aplikasi
- **Teknologi**: CSS3
- **Fitur**:
  - Responsive design
  - Modern UI/UX
  - Dark/light theme support
  - Mobile-friendly

---

## Troubleshooting

| Error | Penyebab | Solusi |
|-------|----------|--------|
| `php: command not found` | PHP tidak terinstall di sistem | **macOS**: `brew install php`<br>**Ubuntu**: `sudo apt install php`<br>**Windows**: Download dari windows.php.net |
| `Address already in use` | Port 8000 sudah digunakan aplikasi lain | `lsof -i :8000`<br>`kill -9 [PID]`<br>Atau gunakan port lain: `php -S localhost:8080` |
| `Permission denied` | File tidak memiliki permission yang benar | `chmod 644 *.json *.log`<br>`chmod 755 *.php`<br>`chown www-data:www-data *.json *.log` |
| `Invalid JSON` | File JSON tidak valid atau corrupt | `php -l data-lokasi.json`<br>Gunakan online JSON validator<br>Periksa syntax JSON |
| `Connection refused` | API perangkat tidak dapat diakses | Cek koneksi internet<br>`ping [IP_ADDRESS]`<br>Cek firewall/port blocking |
| `Class not found` | PHP extension tidak terinstall | `sudo apt install php-curl php-json php-mbstring`<br>Restart web server |
| `404 Not Found` | File tidak ditemukan | Cek path file benar<br>Cek permission folder<br>Cek web server configuration |
| `500 Internal Server Error` | Error di PHP script | Cek error log PHP<br>`tail -f /var/log/php_errors.log`<br>Cek syntax PHP |
| `CORS error` | Browser memblokir request | Tambahkan header CORS di PHP<br>Atau gunakan proxy |
| `Timeout` | Request API terlalu lama | Tambah timeout di PHP<br>Cek koneksi internet<br>Optimasi query API |
| `Memory limit exceeded` | PHP memory limit tercapai | `ini_set('memory_limit', '256M');`<br>Optimasi query<br>Implementasi pagination |
| `File not writable` | File tidak bisa ditulis | `chmod 666 *.json *.log`<br>Cek disk space<br>Cek ownership file |
| `Timezone error` | Waktu log tidak sesuai | `date_default_timezone_set('Asia/Jakarta');`<br>Cek jam server |
| `Empty response` | API tidak mengembalikan data | Cek URL API benar<br>Cek token API valid<br>Cek format response |
| `JavaScript error` | Error di frontend | F12 → Console<br>Cek syntax JavaScript<br>Cek dependencies (jQuery) |
| `Dashboard blank` | Data tidak dimuat | Cek network tab browser<br>Cek file api.log<br>Cek permission file |
| `Data lokasi tidak muncul` | File data-lokasi.json kosong atau error | Periksa format JSON<br>Pastikan field wajib terisi<br>Validasi syntax JSON |
| `Status perangkat selalu offline` | API perangkat tidak dapat diakses | Cek koneksi internet<br>Cek IP dan port perangkat<br>Cek token API valid |
| `Catatan tidak tersimpan` | Permission file notes.json | `chmod 666 notes.json`<br>Cek disk space<br>Cek ownership file |
| `Reset statistik gagal` | Permission atau backup error | Cek permission file statistik<br>Cek disk space untuk backup<br>Cek log resetAllStatistic.php |
| `Log perangkat kosong` | File device_status.log kosong | Cek permission file log<br>Cek apakah monitoring berjalan<br>Cek api-handler.php |
| `Detail lokasi tidak muncul` | File data-lokasi.json tidak ditemukan | Cek path file benar<br>Cek permission file<br>Cek format JSON |
| `Auto-refresh tidak berfungsi` | JavaScript error atau network issue | Cek console browser (F12)<br>Cek koneksi internet<br>Cek interval refresh |
| `Sorting tabel tidak bekerja` | JavaScript error atau data kosong | Cek console browser<br>Cek data yang di-sort<br>Cek fungsi sorting |
| `Export data gagal` | Browser tidak mendukung atau data kosong | Cek browser compatibility<br>Cek data yang akan di-export<br>Cek permission download |
| `Login admin gagal` | Kredensial salah atau sistem auth error | Cek username/password<br>Cek sistem autentikasi<br>Cek database admin |
| `Backup data gagal` | Permission atau disk space | Cek permission folder backup<br>Cek disk space tersedia<br>Cek path backup |
| `Import data error` | Format file tidak sesuai | Cek format file import<br>Cek struktur data<br>Cek permission file |
| `Notification tidak muncul` | Browser notification blocked | Allow notification di browser<br>Cek permission notification<br>Cek JavaScript notification |
| `Print laporan gagal` | Printer tidak terdeteksi atau format error | Cek printer terhubung<br>Cek format laporan<br>Cek browser print settings |

### Debugging Tools

#### Browser Developer Tools (F12)
- **Console**: Cek error JavaScript
- **Network**: Cek request/response API
- **Elements**: Cek struktur HTML
- **Application**: Cek storage dan cache

#### PHP Debug Commands
```bash
# Cek versi PHP
php --version

# Validasi JSON
php -l data-lokasi.json

# Test PHP syntax
php -l api-handler.php

# Monitor log real-time
tail -f api.log
tail -f device_status.log

# Cek proses PHP
ps aux | grep php

# Cek port yang digunakan
netstat -an | grep 8000
```

#### Log Files untuk Debug
- `api.log`: Log aktivitas API
- `device_status.log`: Log status perangkat
- Browser console: Error JavaScript
- PHP error log: Error PHP server

### Troubleshooting Khusus User

#### A. Masalah Menambah Data Lokasi

| Error | Penyebab | Solusi |
|-------|----------|--------|
| `Data lokasi tidak tersimpan` | Format JSON tidak valid | Periksa syntax JSON<br>Pastikan semua field wajib terisi<br>Gunakan JSON validator online |
| `ID lokasi duplikat` | ID sudah ada di data-lokasi.json | Gunakan ID unik untuk lokasi baru<br>Cek existing ID di file JSON |
| `Field wajib kosong` | Data tidak lengkap | Pastikan field: id, Nama Site, Alamat, Nama PIC terisi |
| `Format alamat salah` | Alamat tidak sesuai format | Gunakan format: "Jalan, Kecamatan, Kota" |
| `Nomor telepon tidak valid` | Format WhatsApp link salah | Gunakan format: "https://wa.me/+6281234567890" |
| `Link maps tidak bekerja` | URL Google Maps salah | Pastikan URL maps valid dan bisa diakses |
| `Data lokasi hilang setelah refresh` | File tidak tersimpan dengan benar | Cek permission file<br>Cek disk space<br>Backup data sebelum edit |

#### B. Masalah Monitoring Perangkat

| Error | Penyebab | Solusi |
|-------|----------|--------|
| `Perangkat baru tidak terdeteksi` | Belum ditambahkan ke api-handler.php | Tambahkan konfigurasi di array $locations |
| `API token tidak valid` | Token API salah atau expired | Cek token di perangkat Wifi Coin<br>Update token di api-handler.php |
| `IP perangkat tidak bisa diakses` | IP salah atau perangkat offline | Cek IP perangkat<br>Test ping ke IP<br>Cek koneksi jaringan |
| `Port API tidak terbuka` | Port API perangkat tertutup | Cek port di perangkat<br>Cek firewall perangkat<br>Cek router settings |
| `Status perangkat tidak update` | Monitoring tidak berjalan | Cek api-handler.php berjalan<br>Cek cron job (jika ada)<br>Cek log monitoring |
| `Data statistik tidak akurat` | Cache data lama | Clear cache browser<br>Reset statistik perangkat<br>Cek data real-time |

#### C. Masalah Catatan Lokasi

| Error | Penyebab | Solusi |
|-------|----------|--------|
| `Catatan tidak bisa ditambah` | Permission file notes.json | `chmod 666 notes.json`<br>Cek disk space<br>Cek ownership file |
| `Catatan hilang setelah refresh` | File tidak tersimpan | Cek permission write<br>Cek disk space<br>Backup notes.json |
| `Edit catatan tidak bekerja` | JavaScript error atau data corrupt | Cek console browser<br>Cek format notes.json<br>Validasi JSON |
| `Hapus catatan gagal` | Permission atau data tidak ditemukan | Cek permission file<br>Cek ID catatan valid<br>Cek struktur data |
| `Catatan duplikat` | Data entry error | Cek data sebelum simpan<br>Validasi input<br>Hapus duplikat manual |

#### D. Masalah Dashboard dan UI

| Error | Penyebab | Solusi |
|-------|----------|--------|
| `Tabel dashboard kosong` | Data tidak dimuat atau error | Cek koneksi internet<br>Cek api-handler.php<br>Cek console browser |
| `Sorting tidak bekerja` | JavaScript error atau data kosong | Cek console browser (F12)<br>Cek data yang di-sort<br>Refresh halaman |
| `Auto-refresh tidak berfungsi` | JavaScript error atau network issue | Cek console browser<br>Cek interval refresh<br>Cek koneksi internet |
| `Link detail tidak bekerja` | Path file salah atau permission | Cek path detail.html<br>Cek permission file<br>Cek URL parameter |
| `Menu navigasi error` | JavaScript error atau CSS issue | Cek console browser<br>Cek file styles.css<br>Cek jQuery loaded |
| `Responsive design error` | CSS media query error | Cek file styles.css<br>Cek viewport meta tag<br>Cek browser compatibility |

#### E. Masalah Export dan Backup

| Error | Penyebab | Solusi |
|-------|----------|--------|
| `Export data gagal` | Browser tidak mendukung atau data kosong | Cek browser compatibility<br>Cek data yang akan di-export<br>Cek permission download |
| `Backup data gagal` | Permission atau disk space | Cek permission folder backup<br>Cek disk space tersedia<br>Cek path backup |
| `Import data error` | Format file tidak sesuai | Cek format file import<br>Cek struktur data<br>Cek permission file |
| `Download laporan gagal` | Browser security atau format error | Allow download di browser<br>Cek format laporan<br>Cek file size |
| `Print laporan error` | Printer tidak terdeteksi atau format error | Cek printer terhubung<br>Cek format laporan<br>Cek browser print settings |

#### F. Masalah Konfigurasi Sistem

| Error | Penyebab | Solusi |
|-------|----------|--------|
| `Timezone tidak sesuai` | Server timezone salah | Set timezone di PHP<br>Cek server time<br>Update timezone di semua file PHP |
| `Waktu log tidak akurat` | Timezone atau format waktu salah | `date_default_timezone_set('Asia/Jakarta');`<br>Cek format timestamp<br>Cek server time |
| `Permission file error` | File permission tidak sesuai | `chmod 644 *.json *.log`<br>`chmod 755 *.php`<br>Cek ownership file |
| `Disk space penuh` | Storage server habis | Cek disk usage<br>Clear log files lama<br>Backup dan hapus data lama |
| `Memory limit exceeded` | PHP memory limit tercapai | `ini_set('memory_limit', '256M');`<br>Optimasi query<br>Implementasi pagination |

### Panduan Menambah dan Mengelola Data

#### A. Menambah Lokasi Baru

**Langkah 1: Edit data-lokasi.json**
```json
{
  "id": "ID_UNIK_LOKASI",
  "Nama Site": "Nama Lokasi",
  "Alamat": "Jalan, Kecamatan, Kota",
  "Nama PIC": "Nama Penanggung Jawab",
  "No Telp": "https://wa.me/+6281234567890",
  "WIRElESS/OPTIK": "Single/Multi",
  "SN ONT": "Serial Number ONT",
  "ID PELANGGAN": "ID Pelanggan",
  "IP LINK ONT": "IP Address ONT",
  "IP ROUTER (MIKROTIK)": "IP Router Mikrotik",
  "NOdeMCU": "http://IP_ADDRESS:PORT/admin",
  "Maps": "https://maps.app.goo.gl/LINK_MAPS"
}
```

**Langkah 2: Edit api-handler.php**
```php
$locations = [
    [
        "id" => "ID_LOKASI",
        "name" => "Nama Lokasi",
        "alias" => "Alias Lokasi",
        "api_url" => "http://IP_ADDRESS:PORT/admin/api/dashboard?query=TIMESTAMP",
        "api_token" => "TOKEN_API"
    ]
];
```

**Langkah 3: Verifikasi**
- Refresh dashboard
- Cek status perangkat muncul
- Test detail lokasi

#### B. Menambah Catatan Lokasi

**Langkah 1: Buka Detail Lokasi**
- Klik nama lokasi di dashboard
- Scroll ke bagian catatan

**Langkah 2: Tambah Catatan**
- Klik "Tambah Catatan"
- Isi form catatan
- Klik "Simpan"

**Langkah 3: Verifikasi**
- Catatan muncul di list
- Test edit dan hapus catatan

#### C. Reset Statistik Perangkat

**Langkah 1: Backup Data**
- Backup file statistik sebelum reset
- Pastikan data penting tersimpan

**Langkah 2: Reset**
- Klik "Reset All Statistics"
- Konfirmasi reset
- Tunggu proses selesai

**Langkah 3: Verifikasi**
- Dashboard menampilkan data kosong
- Statistik mulai dari 0

#### D. Monitoring Perangkat

**Langkah 1: Cek Status**
- Buka dashboard
- Lihat status online/offline
- Cek log perangkat

**Langkah 2: Troubleshoot Offline**
- Cek koneksi internet
- Cek IP dan port perangkat
- Cek token API

**Langkah 3: Update Konfigurasi**
- Edit api-handler.php jika perlu
- Update IP, port, atau token
- Refresh dashboard

#### E. Backup dan Restore Data

**Langkah 1: Backup**
```bash
# Backup file penting
cp data-lokasi.json backup/data-lokasi.json.backup
cp notes.json backup/notes.json.backup
cp device_status.log backup/device_status.log.backup
```

**Langkah 2: Restore**
```bash
# Restore dari backup
cp backup/data-lokasi.json.backup data-lokasi.json
cp backup/notes.json.backup notes.json
cp backup/device_status.log.backup device_status.log
```

**Langkah 3: Verifikasi**
- Refresh dashboard
- Cek data muncul kembali
- Test semua fitur

---

## Fitur Utama
- **Dashboard utama**: Monitoring status perangkat, statistik online/offline, dan ringkasan penjualan.
- **Log perangkat**: Riwayat status hidup/mati perangkat, waktu real-time, dan pagination.
- **Detail lokasi**: Info lengkap tiap lokasi (alamat, kontak, status, dsb).
- **Catatan lokasi**: Simpan/edit/hapus catatan per lokasi.
- **Reset statistik**: Reset data statistik perangkat.
- **API handler**: Backend PHP untuk pengambilan data real-time.

---

## Struktur Folder & File

```
new-dashboard-Wiko-fix-master/
├── api-handler.php           # API utama, ambil data perangkat & update log
├── device-log.php           # API untuk log perangkat (GET/POST)
├── notes-handler.php        # API catatan lokasi (GET/POST/PUT/DELETE)
├── resetAllStatistic.php    # API reset statistik perangkat
├── data-lokasi.json         # Data master lokasi/perangkat
├── notes.json               # Data catatan lokasi
├── device_status.log        # Log status perangkat (hidup/mati)
├── device_status_last.json  # Cache status terakhir perangkat
├── api.log                  # Log aktivitas API (debug)
├── index.html               # Halaman dashboard utama
├── log.html                 # Halaman log perangkat (riwayat)
├── detail.html              # Halaman detail lokasi
├── styles.css               # Style utama (CSS)
├── img/                     # Logo dan gambar
├── README.md                # Dokumentasi ini
```

---

## Alur Data & Komunikasi

1. **Dashboard (index.html)**
   - Fetch data perangkat dari `api-handler.php` (AJAX/fetch)
   - Render tabel status, statistik, dan link ke detail lokasi
   - Klik menu log → redirect ke `log.html`

2. **Log Perangkat (log.html)**
   - Fetch data log dari `device-log.php` (AJAX/fetch)
   - Render tabel log (waktu, perangkat, status)
   - Waktu log real-time (Asia/Jakarta), auto-update waktu relatif
   - Tombol clear log → POST ke `device-log.php`

3. **Detail Lokasi (detail.html)**
   - Fetch data lokasi dari `data-lokasi.json`
   - Fetch status real-time dari `api-handler.php`
   - Fetch catatan dari `notes-handler.php`
   - Render info lengkap, status, dan catatan

4. **Catatan Lokasi**
   - CRUD catatan via `notes-handler.php` (AJAX/fetch)

5. **Reset Statistik**
   - Tombol reset di index.html → POST ke `resetAllStatistic.php`

---

## Cara Modifikasi & Pengembangan

- **Menambah lokasi/perangkat**: Edit `data-lokasi.json`, tambahkan objek baru.
- **Menambah/ubah catatan**: Via fitur di detail.html, atau edit `notes.json` manual.
- **Custom style**: Edit `styles.css`.
- **Custom logik backend**: Edit file PHP terkait (lihat struktur di atas).
- **Menambah fitur baru**: Buat file HTML/JS/PHP baru, ikuti pola fetch/AJAX yang sudah ada.
- **Debugging**: Cek file `api.log` dan `device_status.log` untuk jejak aktivitas.

---

## Tips Troubleshooting

- **Log tidak update?**
  - Pastikan permission file `.log` dan `.json` bisa dibaca/tulis oleh PHP.
  - Cek error di browser console dan file `api.log`.

- **Waktu log salah/tidak real time?**
  - Pastikan semua file PHP diawali `date_default_timezone_set('Asia/Jakarta');`
  - Cek jam server (gunakan `date` di terminal)

- **Data tidak muncul di dashboard?**
  - Cek fetch ke `api-handler.php` di browser (Network tab)
  - Pastikan `data-lokasi.json` valid (cek pakai JSON validator)

- **Catatan tidak bisa disimpan?**
  - Cek permission file `notes.json`
  - Cek error di browser console

- **Reset statistik gagal?**
  - Cek permission file terkait statistik

---

## Keamanan dan Best Practices

### 1. Keamanan
- **Jangan upload ke internet publik** tanpa autentikasi
- **Gunakan HTTPS** untuk production
- **Validasi input** di semua endpoint
- **Sanitasi data** sebelum disimpan
- **Backup berkala** file konfigurasi

### 2. Performance
- **Implementasi caching** untuk data statis
- **Optimasi query** API
- **Compress response** JSON
- **Monitor log size** dan rotate jika perlu

### 3. Maintenance
- **Update dependencies** secara berkala
- **Monitor error log** dan fix issues
- **Backup data** sebelum update
- **Test di staging** sebelum production

---

## Deployment

### 1. Shared Hosting
1. Upload semua file ke `public_html`
2. Set permission file yang benar
3. Konfigurasi domain/subdomain
4. Test semua fitur

### 2. VPS/Dedicated Server
1. Install LAMP/LEMP stack
2. Upload file ke `/var/www/html`
3. Konfigurasi virtual host
4. Setup SSL certificate
5. Konfigurasi firewall

### 3. Docker (Opsional)
```dockerfile
FROM php:7.4-apache
COPY . /var/www/html/
RUN chmod 644 *.json *.log
EXPOSE 80
```

---

## Catatan Pengembangan
- Semua endpoint API (PHP) tidak ada autentikasi, **jangan upload ke internet publik tanpa proteksi**.
- Untuk deployment di shared hosting, upload semua file ke public_html.
- Untuk backup, cukup backup file `.json` dan `.log`.
- Untuk pengembangan tim, gunakan git agar perubahan terkontrol.

---

## Kontak & Kontributor
- Developer awal: [Nama kamu/organisasi]
- Untuk kontribusi, buat branch baru dan pull request.

---

## Changelog

### v1.0.0 (Current)
- Dashboard monitoring perangkat Wifi Coin
- Log status perangkat real-time
- Detail lokasi dengan catatan
- Reset statistik perangkat
- API handler untuk backend

---

Happy hacking & monitoring!
