# Project RBAC Sederhana

Aplikasi ini dibuat untuk memenuhi tugas autentikasi dan otorisasi. Project menggunakan PHP native, MySQL, session login, role, dan permission.

## Fitur

- Login dan logout menggunakan session.
- Password menggunakan `password_hash()` dan `password_verify()`.
- Otorisasi berdasarkan role: admin, dosen, mahasiswa.
- Otorisasi berdasarkan permission: misalnya `manage_users`, `manage_roles`, dan `manage_permissions`.
- Admin dapat mengelola user, role, permission, dan assign permission ke role.

## Cara Menjalankan

1. Buat database dari file `database.sql` melalui phpMyAdmin atau MySQL client.
2. Pastikan koneksi database di `config/koneksi.php` sesuai dengan server lokal.
3. Buka aplikasi melalui Laragon, misalnya `http://localhost/project-rbac`.

## Akun Demo

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `admin123` |
| Dosen | `dosen` | `dosen123` |
| Mahasiswa | `mahasiswa` | `mahasiswa123` |

## Struktur RBAC

- `users` menyimpan akun dan `role_id`.
- `roles` menyimpan nama role.
- `permissions` menyimpan daftar izin.
- `role_permissions` menghubungkan role dengan permission.

Halaman yang dilindungi memanggil helper dari `config/auth.php`, seperti `require_role()` dan `require_permission()`.
