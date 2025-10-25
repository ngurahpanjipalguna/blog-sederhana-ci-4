# Blog Sederhana dengan CodeIgniter 4

Blog sederhana dengan fitur CRUD (Create, Read, Update, Delete) menggunakan CodeIgniter 4.

## Fitur

- ✅ Menampilkan daftar semua post (public)
- ✅ Membaca detail post (public)
- ✅ Membuat post baru (admin only)
- ✅ Mengedit post (admin only)
- ✅ Menghapus post (admin only)
- ✅ Auto-generate slug dari judul
- ✅ Validasi form
- ✅ Responsive design
- ✅ Autentikasi dengan role-based access (admin/user)
- ✅ Session management

## Autentikasi

### Default Admin Account
- **Username**: admin
- **Password**: admin123
- **Role**: admin

### Role-Based Access Control
- **Public**: Dapat melihat semua post dan detail post
- **Admin**: Dapat membuat, mengedit, dan menghapus post

## Struktur Database

**Tabel: users**
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- username (VARCHAR 50, UNIQUE)
- email (VARCHAR 100, UNIQUE)
- password (VARCHAR 255)
- role (ENUM: 'admin', 'user')
- created_at (DATETIME)
- updated_at (DATETIME)

**Tabel: posts**
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- title (VARCHAR 255)
- slug (VARCHAR 255, UNIQUE)
- content (TEXT)
- author (VARCHAR 100)
- created_at (DATETIME)
- updated_at (DATETIME)

## Cara Menjalankan

### 1. Masuk ke direktori project
```bash
cd blog-sederhana
```

### 2. Jalankan development server
```bash
php spark serve
```

### 3. Akses aplikasi
Buka browser dan akses: `http://localhost:8080/blog`

## URL Routes

### Public Routes
- `/blog` - Menampilkan semua post
- `/blog/{slug}` - Detail post
- `/auth/login` - Halaman login
- `/auth/logout` - Logout

### Admin Only Routes (memerlukan login sebagai admin)
- `/blog/create` - Form membuat post baru
- `/blog/edit/{id}` - Form edit post
- `/blog/delete/{id}` - Hapus post

## Konfigurasi Database

Database sudah dikonfigurasi di file `.env`:
- Host: localhost
- Database: blog_db
- Username: root
- Password: (sesuai dengan yang Anda set)

## Screenshot Fitur

### Halaman Utama
Menampilkan daftar semua post dengan preview konten

### Halaman Detail Post
Menampilkan konten lengkap dari post

### Form Buat/Edit Post
Form untuk membuat atau mengedit post dengan validasi

## Teknologi

- **Framework**: CodeIgniter 4.6.3
- **Database**: MySQL
- **PHP Version**: 7.4+

## Catatan

- Slug otomatis dibuat dari judul post
- CSRF protection sudah aktif
- Semua input di-escape untuk keamanan
- Migration sudah dijalankan
- Password di-hash menggunakan bcrypt
- Session-based authentication
- Admin filter melindungi route CRUD
- UI responsif menyesuaikan role user (admin/visitor)
