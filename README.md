# Diva Oktiana Panca Ramadani
# 312510313
# Lab10Web – PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: class & object, class library (Form, Database), CRUD modular, front controller, routing whitelist, dan URL rewrite.

## Kebutuhan
- PHP 8.x + Apache (XAMPP/Laragon) dengan `mod_rewrite` aktif dan `AllowOverride All`
- MySQL/MariaDB
- Browser & VS Code

## Instalasi
1. Salin folder project ke docroot dengan nama `lab10_php_oop` (mis. `C:\xampp\htdocs\lab10_php_oop`).
2. Impor `database.sql` melalui phpMyAdmin (atau `mysql -u root < database.sql`).
3. Salin `config.example.php` menjadi `config.php`, lalu sesuaikan host, username, password, db_name, dan `base_url`.
4. Jika nama folder berbeda, ubah juga `RewriteBase` di `.htaccess`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess
├── config.php / config.example.php
├── index.php            # front controller + router
├── class/Form.php, Database.php
├── module/artikel/      # index, tambah, ubah, hapus, _form
├── template/            # header, sidebar, footer
├── assets/style.css
├── mobil.php            # contoh class Mobil
├── mahasiswa.php        # Latihan 1
├── form_input.php       # Latihan 2
├── test_koneksi.php     # Latihan 3
├── user_input.php       # Integrasi Form + Database
└── database.sql
```

## Daftar Route (whitelist)
| URL | Fungsi |
|---|---|
| `/lab10_php_oop/artikel/index` | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | Tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=1` | Ubah artikel |
| `/lab10_php_oop/artikel/hapus` | Hapus artikel (POST) |
| route lain | 404 |

## Langkah Pengujian
1. `/mobil.php`, `/mahasiswa.php`, `/form_input.php`, `/test_koneksi.php`, `/user_input.php`.
2. Tambah artikel (coba input kosong dan karakter khusus seperti `O'Reilly "tes" <b>`).
3. Ubah dan hapus artikel.
4. Buka `/lab10_php_oop/admin/rahasia` → harus tampil 404.
