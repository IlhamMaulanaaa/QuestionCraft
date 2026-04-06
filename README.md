# 📚 Nama Project - PWL Team

> Project mata kuliah Pemrograman Web Lanjut menggunakan CodeIgniter 4

## 👥 Anggota Tim

| No | Nama | NIM | Role |
|----|------|-----|------|
| 1  | -    | -   | -    |
| 2  | -    | -   | -    |
| 3  | -    | -   | -    |

## 📋 Deskripsi Project

_Tulis deskripsi singkat project di sini._

## ⚙️ Persyaratan Sistem

- **PHP** >= 8.1
- **Composer** >= 2.0
- **MySQL** >= 5.7 / MariaDB >= 10.3
- **Web Server**: Apache / Nginx (atau gunakan built-in server CI4)
- **Git**

## 🚀 Cara Setup Project (Untuk Anggota Tim Baru)

### 1. Clone Repository

```bash
git clone https://github.com/username/nama-repo.git
cd nama-repo
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
# Copy file template environment
cp .env.example .env
```

Lalu edit file `.env` dan sesuaikan konfigurasi database:

```env
database.default.hostname = localhost
database.default.database = nama_database_kamu
database.default.username = root
database.default.password = password_kamu
```

### 4. Setup Database

```bash
# Buat database di MySQL/XAMPP terlebih dahulu, lalu jalankan migrasi:
php spark migrate
```

### 5. Jalankan Server

```bash
php spark serve
```

Akses di browser: [http://localhost:8080](http://localhost:8080)

## 📁 Struktur Folder Penting

```
├── app/
│   ├── Config/        # Konfigurasi aplikasi (Routes, Database, dll)
│   ├── Controllers/   # Controller (logic request/response)
│   ├── Models/        # Model (interaksi database)
│   ├── Views/         # View (tampilan HTML)
│   ├── Database/
│   │   ├── Migrations/  # File migrasi database
│   │   └── Seeds/       # Data seeder
│   ├── Filters/       # Middleware/filter
│   └── Libraries/     # Library custom
├── public/            # File publik (CSS, JS, gambar)
│   ├── css/
│   ├── js/
│   └── img/
├── tests/             # Unit tests
├── writable/          # Cache, logs, session (auto-generated)
├── .env.example       # Template konfigurasi environment
├── .gitignore         # Daftar file yang tidak di-track Git
└── composer.json      # Dependencies PHP
```

## 🔀 Aturan Git untuk Tim

### Branch Strategy

```
main          → Branch utama (production-ready)
  └── develop → Branch development
       ├── feature/nama-fitur   → Untuk fitur baru
       ├── fix/nama-bugfix      → Untuk perbaikan bug
       └── hotfix/nama-hotfix   → Untuk perbaikan darurat
```

### Workflow

1. **Pull dulu** sebelum mulai kerja:
   ```bash
   git pull origin develop
   ```

2. **Buat branch baru** dari `develop`:
   ```bash
   git checkout -b feature/nama-fitur develop
   ```

3. **Commit dengan pesan yang jelas**:
   ```bash
   git add .
   git commit -m "feat: menambahkan fitur login"
   ```

4. **Push branch** ke remote:
   ```bash
   git push origin feature/nama-fitur
   ```

5. **Buat Pull Request** di GitHub untuk review

### Konvensi Commit Message

| Prefix     | Penggunaan                        |
|------------|-----------------------------------|
| `feat:`    | Menambah fitur baru               |
| `fix:`     | Memperbaiki bug                   |
| `docs:`    | Update dokumentasi                |
| `style:`   | Perubahan format/tampilan         |
| `refactor:`| Refactoring kode                  |
| `test:`    | Menambah/mengubah test            |
| `chore:`   | Update konfigurasi/dependensi     |

## ⚠️ Hal Penting

- **JANGAN** commit file `.env` ke Git (berisi password!)
- **JANGAN** commit folder `vendor/` (bisa di-generate ulang)
- **SELALU** pull sebelum mulai kerja untuk menghindari conflict
- **SELALU** buat branch baru untuk setiap fitur/perbaikan
- Gunakan **Pull Request** untuk review kode sebelum merge

## 📖 Referensi

- [Dokumentasi CodeIgniter 4](https://codeigniter.com/user_guide/)
- [CodeIgniter 4 API Reference](https://codeigniter4.github.io/api/)
