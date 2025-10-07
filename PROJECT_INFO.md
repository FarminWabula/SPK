# SPK MOORA - Laravel Project Information

## Project Overview

Sistem Penilaian Kinerja menggunakan metode MOORA (Multi-Objective Optimization on the basis of Ratio Analysis) untuk menentukan rekomendasi jurusan siswa (IPA/IPS). Aplikasi ini dibangun menggunakan Laravel Framework dengan database PostgreSQL (Supabase).

## Technology Stack

- **Backend Framework:** Laravel 10
- **Database:** PostgreSQL (Supabase)
- **Frontend:** Bootstrap 5, Blade Template Engine
- **PHP Version:** 8.1+
- **Authentication:** Laravel Auth with custom role-based middleware
- **Asset Bundler:** Vite

## Features Implemented

### Authentication & Authorization
- Login system with role-based access control
- Three user roles: Admin, Guru BK, and Siswa
- Custom middleware for role protection
- Secure password hashing

### Admin Module
- Dashboard with statistics
- User management (CRUD)
- Student data management (CRUD)
- Criteria management (CRUD)
- View MOORA calculation results

### Guru BK Module
- Dashboard with statistics
- Input student assessments per criteria
- Process MOORA calculations
- View results and rankings
- View detailed calculation for each student

### Siswa Module
- Dashboard showing profile
- View assessment scores
- View major recommendation (IPA/IPS)
- View ranking and final score

## Database Schema

### Tables
1. **users** - User accounts (admin, guru_bk, siswa)
2. **siswa** - Student data
3. **kriteria** - Assessment criteria
4. **penilaian** - Student assessments
5. **hasil_moora** - MOORA calculation results

### Default Data
- Admin account: username `admin`, password `password`
- Guru BK account: username `guru_bk`, password `password`
- 5 default criteria (C1-C5) with weights totaling 1.0

## Project Structure

```
spk-moora/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── AdminController.php
│   │   │   ├── GuruBKController.php
│   │   │   └── SiswaController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Siswa.php
│   │   ├── Kriteria.php
│   │   ├── Penilaian.php
│   │   └── HasilMoora.php
│   └── Services/
│       └── MooraService.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   └── session.php
├── database/
│   └── migrations/ (via Supabase)
├── public/
│   ├── index.php
│   └── .htaccess
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── auth/
│   │   │   └── login.blade.php
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── users/ (index, create, edit)
│   │   │   ├── siswa/ (index)
│   │   │   ├── kriteria/ (index)
│   │   │   └── hasil.blade.php
│   │   ├── guru_bk/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── penilaian/ (index, input)
│   │   │   ├── moora/ (proses)
│   │   │   └── hasil/ (index, detail)
│   │   └── siswa/
│   │       ├── dashboard.blade.php
│   │       └── no_data.blade.php
│   ├── css/
│   │   └── app.css
│   └── js/
│       ├── app.js
│       └── bootstrap.js
├── routes/
│   ├── web.php
│   └── console.php
├── bootstrap/
│   └── app.php
├── storage/
├── .env
├── .gitignore
├── .htaccess
├── artisan
├── composer.json
├── package.json
├── vite.config.js
├── install.php
├── INSTALL.md
└── README.md
```

## MOORA Calculation Algorithm

The system implements MOORA method with the following steps:

1. **Normalization**
   - Formula: xij* = xij / √(Σxij²)
   - Normalizes values for each criterion

2. **Optimization**
   - Formula: Yi = Σ(wj × xij*) benefit - Σ(wj × xij*) cost
   - Multiplies normalized values by weights
   - Calculates benefit-cost optimization

3. **Ranking**
   - Sorts by highest Yi value
   - Assigns rank to each student

4. **Recommendation**
   - Top 50% → IPA (Science)
   - Bottom 50% → IPS (Social)

## Security Features

- Row Level Security (RLS) on all database tables
- Password hashing using bcrypt
- Role-based access control via middleware
- CSRF protection on forms
- Secure session management
- SQL injection prevention via Eloquent ORM

## Routes

### Public Routes
- `GET /login` - Login page
- `POST /login` - Login process
- `POST /logout` - Logout

### Admin Routes (prefix: /admin)
- Dashboard, Users, Siswa, Kriteria, Hasil
- All CRUD operations protected by admin middleware

### Guru BK Routes (prefix: /guru-bk)
- Dashboard, Penilaian, MOORA Process, Hasil
- Protected by guru_bk middleware

### Siswa Routes (prefix: /siswa)
- Dashboard
- Protected by siswa middleware

## Installation Requirements

1. PHP 8.1+
2. Composer
3. Node.js & NPM
4. PostgreSQL client (optional)
5. Web server or PHP built-in server

## Quick Start

```bash
# Install dependencies
composer install
npm install

# Generate app key
php artisan key:generate

# Build assets
npm run build

# Run application
php artisan serve

# Access at http://localhost:8000
```

## Default Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password |
| Guru BK | guru_bk | password |

## Default Criteria

1. C1 - Nilai Rata-rata Rapor (Bobot: 0.25, Benefit)
2. C2 - Nilai Matematika (Bobot: 0.20, Benefit)
3. C3 - Nilai IPA/Biologi (Bobot: 0.20, Benefit)
4. C4 - Minat Siswa (Bobot: 0.15, Benefit)
5. C5 - Kehadiran (Bobot: 0.20, Benefit)

## Design Features

- Responsive design with Bootstrap 5
- Modern gradient UI
- Icon integration with Bootstrap Icons
- Card-based layouts
- Color-coded role indicators
- Professional dashboard statistics

## Database Configuration

The application uses Supabase PostgreSQL with connection pooling:
- Host: aws-0-ap-southeast-1.pooler.supabase.com
- Port: 6543
- Database: postgres
- All configuration in .env file

## Notes

- Database migrations are handled via Supabase MCP tools
- All views use Blade template engine
- Authentication uses Laravel's built-in Auth system
- Service layer pattern for business logic (MooraService)
- Eloquent ORM for database operations

## Future Enhancements

Possible improvements:
1. PDF report generation
2. Excel export functionality
3. Email notifications
4. Multi-semester support
5. More detailed analytics
6. Student performance charts

## License

Educational and learning purposes.
