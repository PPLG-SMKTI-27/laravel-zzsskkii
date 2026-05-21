# Testing Guide - Laravel Breeze Implementation

## Checklist Testing Manual

### 1. Public Access
- [ ] `GET /` - Akses homepage (welcome page)
- [ ] `GET /project` - Lihat daftar project publik
- [ ] `GET /test-image` - Test image page

### 2. Authentication Routes (Public)
- [ ] `GET /register` - Akses halaman registrasi
- [ ] `POST /register` - Submit form registrasi dengan data baru
- [ ] `GET /login` - Akses halaman login
- [ ] `POST /login` - Submit form login dengan email/password

### 3. Protected Routes (After Login)
- [ ] `GET /dashboard` - Akses dashboard (harus login)
- [ ] `GET /profile` - Akses halaman edit profil
- [ ] `PATCH /profile` - Update informasi profil
- [ ] `POST /logout` - Logout dari aplikasi

### 4. Admin Project Management (Protected)
- [ ] `GET /admin/projects` - Lihat daftar project milik user
- [ ] `GET /admin/projects/create` - Akses form create project
- [ ] `POST /admin/projects` - Submit project baru
- [ ] `GET /admin/projects/{id}/edit` - Edit project tertentu
- [ ] `PUT /admin/projects/{id}` - Update project
- [ ] `DELETE /admin/projects/{id}` - Hapus project

### 5. Additional Features
- [ ] `GET /forgot-password` - Akses halaman reset password
- [ ] `GET /verify-email` - Verifikasi email (jika belum verified)

## Test Data

### User Test Account
```
Email: test@example.com
Password: password
```

Atau buat user baru via `/register`

## API Testing (Optional)

### Register New User
```bash
curl -X POST http://localhost:8000/register \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "name=Test User&email=test@test.com&password=password&password_confirmation=password"
```

### Login
```bash
curl -X POST http://localhost:8000/login \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "email=test@example.com&password=password" \
  -c cookies.txt
```

### Access Protected Route
```bash
curl -X GET http://localhost:8000/dashboard \
  -b cookies.txt
```

## Troubleshooting

### Issue: Login tidak bekerja
**Solusi:**
1. Pastikan migrations sudah dijalankan: `php artisan migrate`
2. Cek database connection di `.env`
3. Restart Laravel server

### Issue: Email verification tidak terkirim
**Solusi:**
1. Atur `MAIL_DRIVER` di `.env` (gunakan `log` untuk development)
2. Cek `storage/logs/laravel.log` untuk error messages

### Issue: CSRF token invalid
**Solusi:**
1. Pastikan `app/Http/Middleware/VerifyCsrfToken.php` tidak exclude routes auth
2. Restart server

### Issue: 404 pada routes
**Solusi:**
1. Jalankan: `php artisan route:cache --clear`
2. Pastikan file `routes/auth.php` ada dan di-include di `routes/web.php`

## Performance Tips

1. **Cache Configuration:**
   ```bash
   php artisan config:cache
   ```

2. **Cache Routes:**
   ```bash
   php artisan route:cache
   ```

3. **Clear All Cache:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   ```

## Security Considerations

1. ✅ CSRF protection active
2. ✅ Password hashing dengan bcrypt
3. ✅ Email verification available
4. ✅ Secure password reset via token
5. ✅ Session security
6. ✅ SQL injection protection (Eloquent ORM)

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User nama
- `email` - Email unique
- `email_verified_at` - Timestamp verifikasi
- `password` - Hashed password
- `remember_token` - Remember me token
- `created_at` - Created timestamp
- `updated_at` - Updated timestamp

### Projects Table
- `id` - Primary key
- `user_id` - Foreign key ke users
- `title` - Project title
- `description` - Project description
- `status` - Project status (Active/Inactive)
- `created_at` - Created timestamp
- `updated_at` - Updated timestamp

## Next Development Steps

1. **Frontend Styling:**
   - Customize Blade components di `resources/views/components/`
   - Update CSS di `resources/css/app.css`
   - Gunakan Tailwind CSS (sudah included)

2. **Email Configuration:**
   - Setup email driver (SMTP, Mailgun, SES, dll)
   - Customize email templates di `resources/views/emails/`

3. **Validation:**
   - Create Form Requests di `app/Http/Requests/`
   - Add custom validation rules

4. **Database:**
   - Add more columns ke users/projects table
   - Create additional models & migrations
   - Setup relationships (User -> Project)

5. **Testing:**
   - Create feature tests di `tests/Feature/`
   - Create unit tests di `tests/Unit/`
   - Run: `php artisan test`
