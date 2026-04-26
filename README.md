# 📚 Sistem Informasi Akademik - UTB

Sistem Informasi Akademik adalah aplikasi web untuk mengelola data akademik di Universitas Teknologi Bandung. Aplikasi ini dibangun dengan **Laravel 12**, **Bootstrap 5.3**, dan **MySQL** sebagai bagian dari tugas **UTS Pemrograman Web 2**.

## 📖 Deskripsi Project

Sistem Informasi Akademik memungkinkan pengguna untuk:
- Mengelola data **Jurusan/Program Studi** dengan akreditasi
- Mengelola data **Mahasiswa** dengan assignmen ke jurusan
- Mengelola data **Mata Kuliah** dengan assignmen ke jurusan dan kredit semester
- Melakukan operasi CRUD (Create, Read, Update, Delete) lengkap
- Mencari dan memfilter data dengan fitur search advanced
- Melihat statistik akademik di dashboard profesional

## ✨ Features

✅ **Authentication System**
- User login dan register dengan validasi
- Password hashing menggunakan bcrypt
- Session management dengan middleware auth
- Logout functionality

✅ **Database Relations (3 Tabel dengan Relasi)**
- Jurusan → Mahasiswa (One to Many)
- Jurusan → Matakuliah (One to Many)
- Mahasiswa → Jurusan (Belongs To)
- Matakuliah → Jurusan (Belongs To)

✅ **CRUD Operations Lengkap**
- Jurusan: Create, Read, Update, Delete dengan akreditasi
- Mahasiswa: Create, Read, Update, Delete dengan relasi jurusan
- Matakuliah: Create, Read, Update, Delete dengan relasi jurusan

✅ **Advanced Features**
- Form validation dengan Request class
- Pagination (10 items per halaman)
- Search functionality dengan multiple criteria
- Dashboard dengan statistik real-time
- User profile page
- Responsive design dengan Bootstrap 5.3
- Dark blue professional theme
- Font Awesome 6.0 icons
- Error handling & user feedback

## 🛠️ Tech Stack

- **Backend**: Laravel 12 Framework
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5.3, Font Awesome 6.0
- **Authentication**: Laravel Built-in Auth
- **ORM**: Eloquent ORM
- **Language**: PHP 8.2+
- **Version Control**: Git

## 📋 System Requirements

- PHP >= 8.2
- Composer (PHP dependency manager)
- MySQL 5.7 or higher
- Node.js & npm (optional for asset compilation)
- Laragon atau web server lainnya

## 🚀 Installation & Setup

### Step 1: Clone Repository

```bash
git clone https://github.com/MuhamadAkbarErgiansyah/UTS_PemrogramanWeb2.git
cd UTS_PemrogramanWeb2
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Setup Database

Edit file `.env` dengan konfigurasi MySQL Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=akademik
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Run Migrations & Seeding

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat semua table database
- Mengisi dengan 5 Jurusan, 8 Mahasiswa, 12 Mata Kuliah
- Membuat user test untuk login

### Step 6: Start Development Server

```bash
php artisan serve
```

Akses aplikasi di: **http://127.0.0.1:8000**

## 🔐 Login Credentials

Gunakan credentials berikut untuk login:

```
Email    : test@example.com
Password : password
```

## 📂 Project Structure

```
akademik/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php      # Dashboard statistics
│   │       ├── JurusanController.php        # Jurusan CRUD
│   │       ├── MahasiswaController.php      # Mahasiswa CRUD
│   │       ├── MatakuliahController.php     # Matakuliah CRUD
│   │       ├── ProfileController.php        # User profile
│   │       └── Auth/
│   │           ├── AuthenticatedSessionController.php
│   │           └── RegisteredUserController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Jurusan.php                      # Jurusan model dengan relationships
│   │   ├── Mahasiswa.php                    # Mahasiswa model
│   │   └── Matakuliah.php                   # Matakuliah model
│   └── Providers/
│       └── AppServiceProvider.php
├── routes/
│   ├── web.php                              # Main route definitions
│   └── console.php
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php                # Master layout
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   ├── register.blade.php
│   │   │   └── profile.blade.php
│   │   ├── jurusan/
│   │   │   ├── index.blade.php              # List view with search
│   │   │   ├── create.blade.php             # Create form
│   │   │   └── edit.blade.php               # Edit form
│   │   ├── mahasiswa/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   └── edit.blade.php
│   │   ├── matakuliah/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   └── edit.blade.php
│   │   ├── dashboard.blade.php              # Dashboard home
│   │   └── welcome.blade.php
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── database/
│   ├── migrations/                          # Database schema
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_04_26_000001_create_jurusan_table.php
│   │   ├── 2026_04_26_000002_create_mahasiswa_table.php
│   │   └── 2026_04_26_000003_create_matakuliah_table.php
│   └── seeders/                             # Sample data
│       ├── DatabaseSeeder.php
│       ├── JurusanSeeder.php               # 5 Jurusan programs
│       ├── MahasiswaSeeder.php             # 8 Students
│       └── MatakuliahSeeder.php            # 12 Courses
├── config/                                 # Configuration files
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   └── ...
├── public/
│   ├── index.php                           # Entry point
│   └── robots.txt
├── storage/                                # File storage
│   ├── app/
│   ├── framework/
│   └── logs/
├── tests/                                  # Unit tests
├── composer.json
├── artisan                                 # CLI tool
├── .env                                    # Environment configuration
└── README.md
```

## 📊 Database Schema

### Jurusan Table
| Column | Type | Constraint |
|--------|------|-----------|
| id_jurusan | BIGINT | PRIMARY KEY, AUTO_INCREMENT |
| nama_jurusan | VARCHAR(100) | UNIQUE, NOT NULL |
| akreditasi | VARCHAR(1) | - |
| created_at | TIMESTAMP | - |
| updated_at | TIMESTAMP | - |

### Mahasiswa Table
| Column | Type | Constraint |
|--------|------|-----------|
| id_mahasiswa | BIGINT | PRIMARY KEY, AUTO_INCREMENT |
| nim | VARCHAR(20) | UNIQUE, NOT NULL |
| nama | VARCHAR(100) | NOT NULL |
| id_jurusan | BIGINT | FOREIGN KEY |
| created_at | TIMESTAMP | - |
| updated_at | TIMESTAMP | - |

### Matakuliah Table
| Column | Type | Constraint |
|--------|------|-----------|
| id_matakuliah | BIGINT | PRIMARY KEY, AUTO_INCREMENT |
| nama_matakuliah | VARCHAR(100) | NOT NULL |
| sks | INT | NOT NULL |
| id_jurusan | BIGINT | FOREIGN KEY |
| created_at | TIMESTAMP | - |
| updated_at | TIMESTAMP | - |

## 📝 Sample Data

### Program Studi (5 Jurusan)
1. S1 Teknik Informatika - Akreditasi A
2. S1 Teknik Industri - Akreditasi A
3. S1 Desain Komunikasi Visual (DKV) - Akreditasi B
4. S1 Bisnis Digital - Akreditasi B
5. S1 Manajemen Retail - Akreditasi B

### Mahasiswa (8 Students)
- NIM: 23552011067 - Muhammad Alphin (Teknik Informatika)
- NIM: 23552011068 - Siti Nurhaliza (Teknik Informatika)
- NIM: 23552011069 - Ahmad Rizki (Teknik Industri)
- NIM: 23552011070 - Eka Putri (Teknik Industri)
- NIM: 23552011071 - Dedi Gunawan (DKV)
- NIM: 23552011072 - Rini Handayani (Bisnis Digital)
- NIM: 23552011073 - Budi Santoso (Manajemen Retail)
- NIM: 23552011074 - Windi Pratama (Teknik Informatika)

### Mata Kuliah (12 Courses)
**Teknik Informatika**: Pemrograman Web 1/2, Database Design
**Teknik Industri**: Sistem Produksi, Optimasi Proses
**DKV**: Desain Grafis, Fotografi
**Bisnis Digital**: E-Commerce, Digital Marketing
**Manajemen Retail**: Manajemen Toko, Customer Service, Supply Chain

## 🔧 Useful Commands

```bash
# Clear application cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Generate new application key
php artisan key:generate

# Access interactive shell
php artisan tinker

# Make new migration file
php artisan make:migration create_table_name

# Make new controller
php artisan make:controller ControllerName

# Make new model
php artisan make:model ModelName

# List all routes
php artisan route:list
```

## 📖 API Routes

### Jurusan Routes
```
GET    /jurusan              - List all jurusan
GET    /jurusan/create       - Show create form
POST   /jurusan              - Store new jurusan
GET    /jurusan/{id}/edit    - Show edit form
PUT    /jurusan/{id}         - Update jurusan
DELETE /jurusan/{id}         - Delete jurusan
```

### Mahasiswa Routes
```
GET    /mahasiswa            - List all mahasiswa
GET    /mahasiswa/create     - Show create form
POST   /mahasiswa            - Store new mahasiswa
GET    /mahasiswa/{id}/edit  - Show edit form
PUT    /mahasiswa/{id}       - Update mahasiswa
DELETE /mahasiswa/{id}       - Delete mahasiswa
```

### Matakuliah Routes
```
GET    /matakuliah           - List all matakuliah
GET    /matakuliah/create    - Show create form
POST   /matakuliah           - Store new matakuliah
GET    /matakuliah/{id}/edit - Show edit form
PUT    /matakuliah/{id}      - Update matakuliah
DELETE /matakuliah/{id}      - Delete matakuliah
```

### Other Routes
```
GET    /                  - Redirect to login
GET    /login             - Login page
POST   /login             - Process login
GET    /register          - Register page
POST   /register          - Process registration
POST   /logout            - Logout
GET    /dashboard         - Dashboard (auth required)
GET    /profile           - User profile (auth required)
```

## 🐛 Troubleshooting

### Database Connection Error
**Solution**: Pastikan MySQL running dan konfigurasi `.env` sudah benar
```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

### Migration Failed
**Solution**: Reset database dan jalankan ulang
```bash
php artisan migrate:fresh --seed
```

### Assets Not Loading
**Solution**: Clear cache dan compile assets
```bash
php artisan cache:clear
php artisan config:clear
npm run build
```

### 404 Not Found Error
**Solution**: Verify routes di `routes/web.php`
```bash
php artisan route:list
```

### Permission Denied
**Solution**: Fix storage folder permissions
```bash
chmod -R 775 storage bootstrap/cache
```

## 📚 Documentation & References

- [Laravel Documentation](https://laravel.com/docs)
- [Bootstrap Documentation](https://getbootstrap.com/)
- [Font Awesome Icons](https://fontawesome.com/)
- [MySQL Documentation](https://dev.mysql.com/doc/)

## 👨‍💻 Author & Course Info

- **Developer**: Muhamad Akbar Ergiansyah
- **Student ID**: 23552011067
- **Universitas**: Universitas Teknologi Bandung
- **Mata Kuliah**: Pemrograman Web 2
- **Dosen Pengampu**: Ipan Saepul Milal, S.Kom.
- **Kelas**: TIF RP 23 CNS A
- **Assignment**: UTS Project

## 📄 License

Project ini dibuat untuk keperluan akademik UTS Pemrograman Web 2.

## 🔗 Repository

**GitHub**: https://github.com/MuhamadAkbarErgiansyah/UTS_PemrogramanWeb2

---

**Version**: 1.0.0
**Last Updated**: April 26, 2026
**Status**: Production Ready ✓


```
akademik/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   └── RegisteredUserController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── JurusanController.php
│   │   │   ├── MahasiswaController.php
│   │   │   └── MatakuliahController.php
│   └── Models/
│       ├── Jurusan.php (with hasMany relations)
│       ├── Mahasiswa.php (with belongsTo relation)
│       ├── Matakuliah.php (with belongsTo relation)
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── create_jurusan_table.php
│   │   ├── create_mahasiswa_table.php
│   │   └── create_matakuliah_table.php
│   └── seeders/
│       ├── JurusanSeeder.php
│       ├── MahasiswaSeeder.php
│       ├── MatakuliahSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       ├── jurusan/ (index, create, edit)
│       ├── mahasiswa/ (index, create, edit)
│       ├── matakuliah/ (index, create, edit)
│       └── dashboard.blade.php
└── routes/
    └── web.php
```

## Routes

### Authentication
```
GET  /login              - Login form
POST /login              - Process login
GET  /register           - Register form
POST /register           - Create user
POST /logout             - Logout
```

### Dashboard (Protected)
```
GET /dashboard           - Dashboard overview
```

### Jurusan (Protected)
```
GET    /jurusan          - List jurusan
GET    /jurusan/create   - Create form
POST   /jurusan          - Store jurusan
GET    /jurusan/{id}/edit - Edit form
PUT    /jurusan/{id}     - Update jurusan
DELETE /jurusan/{id}     - Delete jurusan
```

### Mahasiswa (Protected)
```
GET    /mahasiswa          - List mahasiswa
GET    /mahasiswa/create   - Create form
POST   /mahasiswa          - Store mahasiswa
GET    /mahasiswa/{id}/edit - Edit form
PUT    /mahasiswa/{id}     - Update mahasiswa
DELETE /mahasiswa/{id}     - Delete mahasiswa
```

### Matakuliah (Protected)
```
GET    /matakuliah          - List matakuliah
GET    /matakuliah/create   - Create form
POST   /matakuliah          - Store matakuliah
GET    /matakuliah/{id}/edit - Edit form
PUT    /matakuliah/{id}     - Update matakuliah
DELETE /matakuliah/{id}     - Delete matakuliah
```

## Validation Rules

### Jurusan
- `nama_jurusan`: required, unique, max:100
- `akreditasi`: nullable, max:10

### Mahasiswa
- `nim`: required, unique, max:20
- `nama`: required, max:100
- `id_jurusan`: required, exists:jurusan,id_jurusan

### Matakuliah
- `nama_matakuliah`: required, max:100
- `sks`: required, integer, min:1, max:6
- `id_jurusan`: required, exists:jurusan,id_jurusan

## Key Implementation Details

### 1. Authentication (Login Wajib)
- Middleware 'auth' melindungi semua CRUD routes
- User harus login sebelum akses
- Guest middleware untuk login/register pages
- Session-based authentication

### 2. Database Relations (3 Tabel Relasi)
**Jurusan Model:**
```php
public function mahasiswa() { return $this->hasMany(Mahasiswa::class); }
public function matakuliah() { return $this->hasMany(Matakuliah::class); }
```

**Mahasiswa Model:**
```php
public function jurusan() { return $this->belongsTo(Jurusan::class); }
```

**Matakuliah Model:**
```php
public function jurusan() { return $this->belongsTo(Jurusan::class); }
```

### 3. CRUD Features
- **Create**: Form dengan validation
- **Read**: List dengan pagination (10 items per page)
- **Update**: Edit dengan old() value restoration
- **Delete**: Konfirmasi JavaScript sebelum delete

### 4. Views & UI
- **Bootstrap 5** untuk responsive design
- **Font Awesome** untuk icons
- **Gradient navbar** dengan logout button
- **Alert messages** untuk success/error
- **Form validation** error display
- **Mobile-friendly** layout

### 5. Seeders
- **JurusanSeeder**: 5 jurusan
- **MahasiswaSeeder**: 8 mahasiswa
- **MatakuliahSeeder**: 12 matakuliah
- **DatabaseSeeder**: Automatis seed semua

## Troubleshooting

### Database Error
```bash
php artisan migrate:refresh
php artisan migrate:refresh --seed
```

### Permission Error
```bash
chmod -R 777 storage/ bootstrap/cache/
```

### Cache Clear
```bash
php artisan cache:clear
php artisan config:clear
```

## Development Commands

### Create Model with Migration & Controller
```bash
php artisan make:model ModelName -mcr
```

### Seed Database
```bash
php artisan db:seed
php artisan db:seed --class=JurusanSeeder
```

### Fresh Migration
```bash
php artisan migrate:refresh --seed
```

## Assignment Info

**Matakuliah**: Pemrograman Web 2 / 3 SKS
**Dosen**: Ipan Saepul Milal, S.Kom.
**Ujian**: Take Home Exam
**Kelas**: TIF RP 23 CNS A
**Universitas**: Universitas Teknologi Bandung
**Tanggal**: April 2026

## License

MIT License
