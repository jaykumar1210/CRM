# 🚀 Multi-User CRM System v1.0

A complete, production-ready CRM built with PHP + MySQL + Vanilla JS.
No frameworks. No external libraries. Just clean, readable code.

---

## ⚡ Quick Setup (5 Steps)

### 1. Upload Files
Upload this entire folder to your web server:
- Shared hosting: Upload to `/public_html/crm/`
- VPS: Upload to `/var/www/html/crm/`

### 2. Create Database
In phpMyAdmin or MySQL:
```sql
CREATE DATABASE crm_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Import Schema
Import `database.sql` into your new database.
- phpMyAdmin: Database → Import → Choose `database.sql` → Go

### 4. Configure Database
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'crm_system');
define('DB_USER', 'your_username');  // ← CHANGE
define('DB_PASS', 'your_password');  // ← CHANGE
```

Edit `config/config.php`:
```php
define('BASE_URL', '/crm');  // ← Change to your path
```

### 5. Login!
Visit: `https://yourdomain.com/crm/`
- Admin:   **admin** / password123
- Manager: **jsmith** / password123
- Staff:   **mjones** / password123

> ⚠️ **Demo credentials are for local testing only. Before exposing the application publicly, change or remove every seeded account and configure HTTPS.**

---

## ✅ Verify Installation
Run `php verify.php` on the server command line to check requirements (the script is blocked over HTTP).
**Delete verify.php after confirming it works.**

---

## 📁 File Structure

```
crm/
├── database.sql          ← Import this first
├── index.php             ← Dashboard
├── login.php / logout.php
├── verify.php            ← Delete after install
├── .htaccess             ← Apache security
├── config/
│   ├── database.php      ← ⚙️ Edit DB credentials
│   └── config.php        ← ⚙️ Edit BASE_URL
├── includes/
│   ├── auth.php          ← Session & login
│   ├── functions.php     ← Helpers
│   └── permissions.php   ← RBAC
├── models/
│   ├── User.php
│   ├── Contact.php
│   ├── Company.php
│   ├── Deal.php
│   ├── Task.php
│   └── AuditLog.php
├── views/
│   ├── layouts/          ← header, sidebar, footer
│   ├── contacts/         ← list, create, edit, view
│   ├── companies/        ← list, create, edit, view
│   ├── deals/            ← list, create, edit, view
│   ├── tasks/            ← list, create, edit, view
│   ├── users/            ← list, create, edit (admin)
│   └── audit/            ← logs (admin)
├── ajax/
│   ├── contacts.php, companies.php, deals.php
│   ├── tasks.php, users.php
│   ├── notes.php, timeline.php
└── assets/
    ├── css/style.css
    └── js/app.js
```

---

## 👥 Roles & Permissions

| Feature           | Admin | Manager | Staff |
|-------------------|-------|---------|-------|
| View all records  | ✅    | Team    | Own   |
| Create records    | ✅    | ✅      | ✅    |
| Edit records      | ✅    | Team    | Own   |
| Delete records    | ✅    | Team    | Own   |
| Manage users      | ✅    | ❌      | ❌    |
| View audit logs   | ✅    | ❌      | ❌    |

---

## 🔐 Security Features
- bcrypt password hashing
- Session-based authentication with timeout
- CSRF protection
- SQL injection prevention (PDO prepared statements)
- Input validation & sanitization
- XSS prevention (htmlspecialchars)
- Role-based access control
- Soft delete (data preserved)
- Complete audit trail

---

## 🛠️ Requirements
- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.2+
- PDO + pdo_mysql extensions
- Apache/Nginx web server

---

## 🎨 Customization

**Change brand name** — edit `config/config.php`:
```php
define('APP_NAME', 'My CRM');
```

**Change colors** — edit `assets/css/style.css`:
```css
:root { --primary: #your-color; }
```

**Change timezone** — edit `config/config.php`:
```php
date_default_timezone_set('Europe/London');
```

---

## 💾 Backup (Daily Cron)
```bash
mysqldump -u user -p'pass' crm_system | gzip > backup_$(date +%Y%m%d).sql.gz
```

---

## 🐛 Troubleshooting

| Problem | Solution |
|---------|----------|
| Can't login | Check DB credentials in config/database.php |
| Blank page | Enable display_errors in config/config.php |
| 404 errors | Check BASE_URL matches your install path |
| Permission denied | `chmod 755 .` and `chmod 644 *.php` |
| AJAX not working | Check browser console, verify BASE_URL |

---

**Built with ❤️ — Production Ready · No Frameworks · Pure PHP**
