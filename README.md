# Portfolio Website

Personal portfolio website dengan admin panel untuk mengelola konten.

## 🚀 Fitur

- **Responsive Design** - Mobile-friendly
- **Dark/Light Mode** - Toggle tema
- **Admin Panel** - Kelola profile, skills, projects, contact
- **Modern UI** - Gradient, shadow, animations

## 📋 Teknologi

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Icons:** Font Awesome

## 🛠️ Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/username/portfolio-website.git
   ```

2. **Import database**
   - Buka phpMyAdmin
   - Buat database baru: `portofolio4_db`
   - Import file `database.sql`

3. **Konfigurasi database**
   - Edit `config.php`
   - Sesuaikan dengan kredensial database Anda

4. **Akses website**
   - Portfolio: `http://localhost/portfolio-website/`
   - Admin: `http://localhost/portfolio-website/admin/`
   - Login: `admin` / `admin123`

## 📁 Struktur Folder

```
portfolio-website/
├── admin/              # Admin panel
├── uploads/            # Upload folder
│   ├── profile/        # Profile photos
│   ├── projects/       # Project images
│   └── cv/             # CV files
├── index.php           # Homepage
├── style.css           # Stylesheet
├── script.js           # JavaScript
├── config.php          # Database config
└── database.sql        # Database schema
```

## 🔒 Keamanan

- Password di-hash menggunakan `password_hash()`
- Prepared statements untuk SQL queries
- Sanitasi input dengan `sanitize()` function

## 📝 Lisensi

© 2024 Riska Suhela. All rights reserved.
