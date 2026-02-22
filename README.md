# Secure JavaScript + PHP (PDO) Demo

This project demonstrates a secure pattern for a small website using:
- JavaScript (Fetch API) for client-side requests
- PHP (PDO) for database access
- MySQL for storage

Security controls included:
- Prepared statements (SQL injection mitigation)
- Password hashing (`password_hash`, `password_verify`)
- CSRF token generation + validation
- Hardened session cookies (HttpOnly, Secure when HTTPS, SameSite=Strict)
- Minimal error disclosure
- Safer DOM updates (uses `textContent`)

## File Structure
- `index.html` - UI
- `app.js` - JS client
- `api/config.php` - session hardening + PDO connection
- `api/config.local.php` - local-only credentials (do not commit real secrets)
- `api/csrf.php` - CSRF helpers
- `api/get_csrf.php` - returns CSRF token
- `api/register.php` - create user (for testing)
- `api/login.php` - login endpoint
- `schema.sql` - DB setup

## Setup (Local)
1) Create DB + table:
- Import `schema.sql` in phpMyAdmin, or run it in MySQL CLI.

2) Configure DB credentials (choose ONE):
- **Preferred:** Set environment variables: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
- **Quick local demo:** Edit `api/config.local.php`

3) Serve the project:
- Place the folder in your server root (e.g., `htdocs` for XAMPP, `www` for WAMP, `Sites` for MAMP).
- Browse to `http://localhost/secure_js_php_app/index.html` (path depends on your server).

