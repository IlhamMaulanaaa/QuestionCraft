# 🧠 QuestionCraft

> Aplikasi Bank Soal Otomatis berbasis AI — Mata Kuliah Pemrograman Web Lanjut (PWL)  
> Menggunakan **CodeIgniter 4** + **Gemini API**

## 📋 Deskripsi Project

QuestionCraft adalah aplikasi web yang dapat menghasilkan soal ujian (pilihan ganda & essay) secara otomatis dari materi pembelajaran menggunakan AI (Gemini API).

## ⚙️ Persyaratan Sistem

- **PHP** >= 8.1
- **Composer** (download di https://getcomposer.org)
- **MySQL** / MariaDB (bisa pakai XAMPP)
- **Git** (download di https://git-scm.com)

---

## 🚀 Panduan Setup (Untuk Anggota Tim)

### Langkah 1: Clone Project

Buka **Git Bash** atau **Terminal**, lalu ketik:

```bash
git clone https://github.com/IlhamMaulanaaa/QuestionCraft.git
```

```bash
cd QuestionCraft
```

### Langkah 2: Install Dependencies

```bash
composer install
```

### Langkah 3: Buat File `.env`

```bash
cp .env.example .env
```

Lalu buka file `.env` dan ubah bagian database sesuai dengan komputer kamu:

```
database.default.database = nama_database_kamu
database.default.username = [USERNAME]
database.default.password = [PASSWORD]
```

### Langkah 4: Buat Database

1. Buka **XAMPP** → Start **Apache** dan **MySQL**
2. Buka **phpMyAdmin** (http://localhost/phpmyadmin)
3. Buat database baru dengan nama yang sama seperti di `.env`

### Langkah 5: Jalankan Migrasi Database

```bash
php spark migrate
```

### Langkah 6: Jalankan Aplikasi

```bash
php spark serve
```

Buka browser → http://localhost:8080

---

## 📖 Panduan Git Sederhana (WAJIB BACA!)

### 🔄 Sebelum Mulai Kerja (WAJIB!)

**Selalu ambil update terbaru sebelum ngoding:**

```bash
git pull origin main
```

### ✏️ Setelah Selesai Ngoding

**Simpan dan upload perubahan kamu:**

```bash
git add .
```

```bash
git commit -m "tulis apa yang kamu kerjakan"
```

```bash
git push origin main
```

### 💡 Contoh Commit Message yang Baik

```bash
git commit -m "menambahkan halaman login"
git commit -m "memperbaiki bug di halaman soal"
git commit -m "menambahkan fitur export PDF"
git commit -m "mengubah tampilan dashboard"
```

### ⚠️ Kalau Ada Conflict

Kalau muncul error saat `git pull`, hubungi ketua tim untuk bantuan.

---

## 📁 Struktur Folder Penting

```
app/
├── Controllers/   → Logic aplikasi (seperti otak)
├── Models/        → Interaksi database
├── Views/         → Halaman HTML yang dilihat user
├── Config/        → Pengaturan (Routes, Database)
└── Database/
    └── Migrations/  → Struktur tabel database

public/            → File CSS, JS, gambar
├── css/
├── js/
└── img/
```

## 📖 Referensi

- [Dokumentasi CodeIgniter 4](https://codeigniter.com/user_guide/)
- [Tutorial Git Dasar (Bahasa Indonesia)](https://www.petanikode.com/tutorial/git/)
