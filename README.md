# School Resource Hub

A modern PHP + MySQL platform where students and teachers share notes, past papers, and academic resources.

## Tech

- PHP 8+ (core PHP, no frameworks)
- MySQL 5.7+ / MariaDB 10+
- Vanilla HTML/CSS/JS + AJAX
- PDO with prepared statements, CSRF tokens, hardened sessions

## Install (XAMPP)

1. **Copy the project** into your XAMPP `htdocs/` folder:
   ```
   C:\xampp\htdocs\school-resource-hub\
   ```

2. **Start Apache and MySQL** from the XAMPP control panel.

3. **Create the database**:
   - Open <http://localhost/phpmyadmin>
   - Click **Import**, choose `database/schema.sql`, click **Go**.

4. **Set the admin password** (the seeded hash in `schema.sql` is a placeholder).
   Either:
   - Visit `/register.php`, create any account, then promote it to admin in phpMyAdmin:
     ```sql
     UPDATE users SET role='admin' WHERE email='you@example.com';
     ```
   - Or generate a hash and update the seeded admin row:
     ```php
     <?php echo password_hash('YourPassword', PASSWORD_DEFAULT);
     ```

5. **Update config** if needed: `config/config.php`
   - `DB_USER` / `DB_PASS` — default XAMPP uses `root` with empty password.
   - `SITE_URL` — must match the URL you access the app from.

6. **Permissions**: make sure `uploads/` is writable by Apache.

7. **Visit**: <http://localhost/school-resource-hub/>

## Roles

- **Student** — register, upload (pending review), download, comment, like, bookmark.
- **Teacher** — same as student, plus uploads are still moderated by admin.
- **Admin** — full CRUD on resources, users, subjects, categories, comments, messages, and site settings.

## Folder structure

```
school-resource-hub/
├── admin/              Admin dashboard pages
├── api/                AJAX endpoints (search, like, bookmark)
├── assets/             css, js, images
├── config/             DB and site config
├── database/           schema.sql
├── includes/           functions, layout headers/footers
├── student/            Student dashboard
├── teacher/            Teacher dashboard
├── uploads/            Uploaded files (Apache-writable; .htaccess blocks scripts)
├── index.php           Homepage
├── login.php / register.php / logout.php
├── forgot-password.php / reset-password.php
├── resources.php       Browse + search + filters
├── resource.php        Resource detail + comments + like/bookmark
├── upload.php          New upload form
├── download.php        Force-download endpoint
├── profile.php         Edit profile / change password
├── contact.php         Contact form
└── 403.php / 404.php / 500.php / maintenance.php
```

## Security

- All SQL via PDO prepared statements
- Passwords with `password_hash()` (bcrypt)
- CSRF token on every POST (`csrf_check()`)
- Output escaping with `e()` (htmlspecialchars)
- Session regeneration on login + httponly + samesite cookies
- `uploads/.htaccess` blocks PHP execution inside the upload directory
- File-extension allowlist + max-size limit on uploads

## Notes

- Password reset emails are not sent (no SMTP configured). In **dev mode** the reset link is shown directly on the forgot-password page — wire up PHPMailer or your provider before production.
- The forum/Q&A, badges, leaderboard, analytics charts, and database backup modules were intentionally out of scope for this MVP build; the schema and folder layout leave room to add them.
