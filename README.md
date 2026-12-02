# KantinKu — Sistem Pengelolaan Menu Kantin

**KantinKu** merupakan aplikasi berbasis website yang dikembangkan untuk membantu pengelolaan informasi menu makanan dan minuman pada kantin. Sistem ini menyediakan halaman administrator untuk mengelola data menu dan halaman pelanggan untuk melihat informasi menu serta ketersediaannya.

## 1. Tujuan Pengembangan

Pengembangan KantinKu bertujuan untuk:
- Mempermudah administrator dalam mengelola data menu kantin.
- Mempermudah pelanggan dalam melihat daftar makanan dan minuman.
- Menyediakan informasi harga dan ketersediaan menu.
- Menerapkan konsep Object-Oriented Programming (OOP).
- Mengimplementasikan RESTful API untuk pengelolaan data.
- Menerapkan pengelolaan kode menggunakan Git dan GitHub.

## 2. Fitur Aplikasi

### A. Administrator
- Dashboard administrator.
- Melihat daftar menu.
- Menambahkan menu baru.
- Mengubah informasi menu.
- Menghapus menu.
- Mengelola kategori menu.
- Mengubah status ketersediaan menu.

### B. Pelanggan
- Melihat halaman beranda.
- Melihat daftar menu makanan dan minuman.
- Melihat informasi harga.
- Mencari menu.
- Memfilter menu berdasarkan kategori.
- Memfilter menu berdasarkan ketersediaan.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.4 | Bahasa pemrograman backend |
| CodeIgniter 4 | Framework aplikasi |
| MySQL | Database |
| Bootstrap 5 | Framework antarmuka |
| JavaScript | Interaksi frontend dan integrasi API |
| HTML5 | Struktur halaman website |
| CSS3 | Pengaturan tampilan |
| Composer | Pengelolaan dependency PHP |
| Git | Version control |
| GitHub | Repository dan penyimpanan kode sumber |
| Laragon | Lingkungan pengembangan lokal |

## 4. Struktur Folder Proyek

```text
kantinku/
│
├── app/
│   ├── Commands/
│   ├── Config/
│   ├── Controllers/
│   │   └── Api/
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   ├── Domain/
│   ├── Models/
│   ├── Services/
│   └── Views/
│       ├── admin/
│       ├── customer/
│       ├── errors/
│       └── layouts/
│
├── public/
│   └── assets/
│       ├── css/
│       └── js/
│
├── tests/
├── writable/
├── builds
├── composer.json
├── composer.lock
├── env
├── README.md
└── spark
```

## 5. Penerapan Object-Oriented Programming (OOP)

KantinKu menerapkan konsep OOP melalui beberapa komponen:

- **MenuItem:** Class dasar untuk merepresentasikan objek menu.
- **FoodMenu:** Class untuk merepresentasikan menu makanan.
- **DrinkMenu:** Class untuk merepresentasikan menu minuman.
- **MenuItemFactory:** Mengatur proses pembuatan objek menu.
- **MenuService:** Menangani logika bisnis pengelolaan menu.

Pemisahan tersebut bertujuan agar kode program lebih terstruktur, mudah dikembangkan, dan lebih mudah dipelihara.

## 6. Database

KantinKu menggunakan database MySQL dengan tabel utama:

database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan username dan password database dengan konfigurasi MySQL pada perangkat masing-masing.

### Langkah 4 — Buat Database

Buat database dengan nama:

```sql
CREATE DATABASE kantinku_db;
```

### Langkah 5 — Jalankan Migration

```bash
php spark migrate
```

### Langkah 6 — Jalankan Seeder

```bash
php spark db:seed CategorySeeder
```

Kemudian:

```bash
php spark db:seed MenuSeeder
```

### Langkah 7 — Jalankan Aplikasi

```bash
php spark serve --port 8080
```

### Tabel Categories
Menyimpan informasi kategori menu.

### Tabel Menus
Menyimpan informasi menu makanan dan minuman, termasuk kategori, nama menu, deskripsi, harga, dan status ketersediaan.

Pembuatan struktur tabel dilakukan menggunakan fitur Database Migration CodeIgniter 4, sedangkan pengisian data awal dilakukan menggunakan Database Seeder.

## 7. RESTful API

KantinKu menyediakan RESTful API untuk pengelolaan data menu.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/menus` | Mengambil seluruh daftar menu |
| GET | `/api/menus/{id}` | Mengambil detail menu |
| POST | `/api/menus` | Menambahkan menu |
| PUT | `/api/menus/{id}` | Memperbarui data menu |
| PATCH | `/api/menus/{id}/availability` | Mengubah ketersediaan menu |
| DELETE | `/api/menus/{id}` | Menghapus menu |

API digunakan sebagai penghubung antara antarmuka aplikasi dengan data yang tersimpan di database.

## 8. Persyaratan Sistem

Sebelum menjalankan KantinKu, pastikan perangkat telah memiliki:

- PHP 8.4.
- Composer.
- MySQL atau MariaDB.
- Laragon atau lingkungan server PHP lainnya.
- Git.

## 9. Cara Instalasi dan Menjalankan Aplikasi

### Langkah 1 — Clone Repository

```bash
git clone https://github.com/Iskandar2205/KOMPRE-PEMROGRAMAN.git
```

Masuk ke folder repository:

```bash
cd KOMPRE-PEMROGRAMAN
```

### Langkah 2 — Instal Dependency

```bash
composer install
```

### Langkah 3 — Konfigurasi Environment

Salin file `env` menjadi `.env`.

Pada Git Bash:

```bash
cp env .env
```

Kemudian buka `.env` dan sesuaikan konfigurasi aplikasi serta database.

Contoh konfigurasi:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = kantinku_db
database.default.username = root
database.default.password =
Aplikasi dapat diakses melalui:

- Halaman beranda: `http://localhost:8080/`
- Daftar menu: `http://localhost:8080/menu`
- Dashboard administrator: `http://localhost:8080/admin`

## 10. Pengujian RESTful API

Endpoint API dapat diuji menggunakan browser atau aplikasi pengujian API seperti Postman.

Contoh mengambil daftar menu:

```http
GET http://localhost:8080/api/menus
```

Contoh mengambil detail menu:

```http
GET http://localhost:8080/api/menus/1
```

API mengembalikan data dalam format JSON.

## 11. Version Control

Pengembangan KantinKu menggunakan Git sebagai sistem pengelolaan versi dan GitHub sebagai repository proyek.

Setiap tahapan pengembangan dicatat melalui commit dengan pesan yang menggambarkan perubahan yang dilakukan.

Contoh perintah Git:

```bash
git add .
git commit -m "deskripsi perubahan"
git push
```

## 12. Penutup

KantinKu dikembangkan sebagai proyek pembelajaran pengembangan sistem informasi berbasis website dengan menerapkan CodeIgniter 4, konsep OOP, database MySQL, RESTful API, Bootstrap 5, dan pengelolaan repository menggunakan GitHub.

Melalui aplikasi ini, diharapkan proses pengelolaan informasi menu kantin dapat dilakukan dengan lebih terstruktur dan mudah diakses.


---

## 13. Dockerization

KantinKu telah dikonfigurasi menggunakan Docker untuk menyediakan lingkungan pengembangan aplikasi yang terisolasi dan konsisten.

### Teknologi Docker

- Docker Desktop
- Docker Compose
- PHP 8.4 dengan Apache
- MySQL 8.0
- CodeIgniter 4

### Arsitektur Container

| Container | Teknologi | Port |
|---|---|---|
| kantinku-app | PHP 8.4 + Apache | 8080 |
| kantinku-db | MySQL 8.0 | 3307 |

### Menjalankan Aplikasi dengan Docker

1. Pastikan Docker Desktop sudah berjalan.
2. Buka terminal pada direktori proyek KantinKu.
3. Jalankan perintah:

```bash
docker compose up -d --build
```

4. Periksa status container:

```bash
docker compose ps
```

5. Jalankan database migration:

```bash
docker compose exec app php spark migrate
```

6. Masukkan data kategori:

```bash
docker compose exec app php spark db:seed CategorySeeder
```

7. Masukkan data menu:

```bash
docker compose exec app php spark db:seed MenuSeeder
```

Catatan: Seeder dijalankan satu kali pada database baru. Jangan mengulangnya jika data awal sudah dimasukkan.

### Mengakses Aplikasi

- Beranda: http://localhost:8080
- Daftar Menu: http://localhost:8080/menu
- Dashboard Admin: http://localhost:8080/admin
- RESTful API: http://localhost:8080/api/menus

### Pengelolaan Container

Melihat container:

```bash
docker compose ps
```

Melihat log:

```bash
docker compose logs
```

Menghentikan container:

```bash
docker compose down
```

Menjalankan kembali container:

```bash
docker compose up -d
```

Catatan: Perintah docker compose down tidak menghapus volume database. Hindari penggunaan docker compose down -v apabila data database masih ingin dipertahankan.

### Penyimpanan Database

KantinKu menggunakan Docker Named Volume bernama `kantinku_mysql_data` untuk mempertahankan data MySQL meskipun container dihentikan atau dibuat ulang.
