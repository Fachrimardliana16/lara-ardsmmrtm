# Ardson Maritime API

Private PHP API used by the public site and admin console. Laravel routes
`/api/v1/*` to `public/api/index.php`; the same file can be served directly by
Apache/Nginx.

## Layout

```
public/api/                 public front controller and routes (no secrets)
public/api/config.php       non-secret paths/CORS; secrets loaded below
storage/api/                private, outside public/
  ardon.sqlite              SQLite database (0600)
  data/seed.json            private seed data
  data/settings-default.json
  uploads/cv/               encrypted CVs (0600)
  logs/app.log              operational log (0600)
  secrets.php               admin hash + CV/backup encryption keys (0600)
database/ardson-api/        canonical schemas
docs/deploy/                Nginx hardening example
```

Never put the database, seed data, logs, CVs, or encryption keys under
`public/`. `.htaccess` is only a defence-in-depth layer; Nginx and
`php artisan serve` do not read it.

## Fresh install (SQLite)

```bash
mkdir -p storage/api/{data,logs,uploads/cv,tmp,ratelimit}
chmod 700 storage/api storage/api/{data,logs,uploads,uploads/cv,tmp,ratelimit}
sqlite3 storage/api/ardson.sqlite < database/ardson-api/schema.sqlite.sql
cp <private-seed>.json storage/api/data/seed.json
php -r '$c=require "public/api/config.php"; /* create secrets.php with admin_password_hash, cv_key, backup_key */'
chmod 600 storage/api/secrets.php storage/api/ardson.sqlite
```

`admin_password_hash` must be a `password_hash()` result. Generate keys with
`bin2hex(random_bytes(32))`. Then create the first admin through a trusted
local process; the web installers were removed deliberately.

## Fresh install (MySQL/MariaDB)

Import `database/ardson-api/schema.sql`. Set `db.driver` to `mysql` and add
host/name/user/pass in `public/api/config.php` and keep that file outside
version control. Use the same private seed and secrets setup. The MySQL schema
matches the SQLite/API shape.

## Security rules

- `APP_ENV=production`, `APP_DEBUG=false`.
- HTTPS only; HSTS is sent on secure requests.
- `security.virus_scan_strict=true` and a working ClamAV (`clamdscan` or
  `clamd`) are required for CV uploads.
- CV encryption fails closed when `cv_key` is missing.
- Backups are encrypted with `backup_key`; download/restore is super-admin
  only and restore requires the filename and current password.
- Every admin route is permission-checked; users/roles/backups/logs are
  super-admin only.
- Rate limits are atomic and fail closed if the limiter cannot write.

## Health

`GET /api/v1/health` checks the database and returns `503` if unavailable.
