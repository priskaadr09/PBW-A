# 📰 Tugas Pemrograman Berbasis Web

## Implementasi Laravel & Filament – Resource Komentar

Proyek ini dibuat sebagai pemenuhan tugas mata kuliah **Pemrograman Berbasis Web**, dengan fokus pada penggunaan **Laravel** sebagai framework backend dan **Filament** sebagai admin panel.
Tugas utamanya adalah **menambahkan Resource Komentar** yang menampilkan daftar komentar yang masuk pada portal berita.

---

## 🚀 Teknologi yang Digunakan

* **Laravel 10**
* **Filament Admin Panel**
* **MySQL** sebagai database
* **Blade Template** untuk tampilan portal berita
* **Eloquent ORM** untuk manajemen data

---

## 🎯 Fitur Utama

### 🔹 1. Admin Dashboard (Filament)

Admin dapat mengelola seluruh data melalui panel Filament, meliputi:

#### ✔ Resource Wartawan

Mengelola data wartawan yang membuat berita.

#### ✔ Resource News (Berita)

CRUD untuk berita yang ditampilkan di portal publik.

#### ✔ Resource Komentar *(Fitur utama tugas)*

Menampilkan daftar komentar yang masuk dari halaman detail berita.
Pada resource ini admin dapat:

* Melihat list komentar
* Menghapus komentar
* Melihat komentar berdasarkan berita tertentu

---

## 🌐 Portal Berita (Frontend)

Pengguna dapat melihat daftar berita dan membuka detail berita.

### ✔ Halaman List Berita

Menampilkan seluruh berita yang dipublikasikan.

### ✔ Halaman Detail Berita

Berisi:

* Judul, isi berita, dan penulis
* Form tambah komentar
* Daftar komentar yang ditampilkan secara real-time setelah pengiriman

---

## 📷 Screenshots

Berikut adalah beberapa tangkapan layar sebagai bukti hasil implementasi:

### 🔸 1. Dashboard Utama Admin Filament
![WhatsApp Image 2025-11-25 at 23 38 24 (3)](https://github.com/user-attachments/assets/0d35e2ef-c294-4827-a988-8544f5cd4750)

### 🔸 2. Resource Wartawan

![WhatsApp Image 2025-11-25 at 23 38 24 (4)](https://github.com/user-attachments/assets/722951d0-ab2b-47ca-bb91-225f929bc975)

### 🔸 3. Resource News

![WhatsApp Image 2025-11-25 at 23 38 24 (1)](https://github.com/user-attachments/assets/28112a6d-1836-44d3-9a6a-7d90b65850ef)  

### 🔸 4. Resource Komentar

![WhatsApp Image 2025-11-25 at 23 38 25](https://github.com/user-attachments/assets/c90fbb4c-d61a-4784-9a17-bb140c46e80e)

### 🔸 5. Dashboard Utama Portal Berita

Berisi list berita yang tampil ke user.
![WhatsApp Image 2025-11-25 at 23 38 24 (2)](https://github.com/user-attachments/assets/75bfbb69-f6e2-4ff3-a33e-16c02ca80d38)

### 🔸 6. Halaman Detail Berita

Berisi konten berita serta daftar komentar dan form tambah komentar.

![WhatsApp Image 2025-11-25 at 23 38 24](https://github.com/user-attachments/assets/a87c8254-a3d7-4815-a9d9-4e8faad91e1a)

---

## 📁 Struktur Proyek (Singkat)

```
app/
 ├─ Models/
 │   ├─ News.php
 │   ├─ Wartawan.php
 │   └─ Komentar.php
 ├─ Filament/
 │   ├─ Resources/
 │   │   ├─ NewsResource/
 │   │   ├─ WartawanResource/
 │   │   └─ KomentarResource/
resources/
 ├─ views/
 │   ├─ berita/index.blade.php
 │   └─ berita/show.blade.php
```

---

## 🧩 Cara Menjalankan Proyek

1. Clone repository
2. Install dependencies

   ```bash
   composer install
   npm install && npm run build
   ```
3. Konfigurasi file `.env`
4. Migrasi database

   ```bash
   php artisan migrate --seed
   ```
5. Jalankan aplikasi

   ```bash
   php artisan serve
   ```

---

## Nama : Priska Adriani
<br>
## NPM  : 4523210085

---
