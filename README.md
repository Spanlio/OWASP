# Pieteikumu sistēma — secure ticket system (OWASP Top 10:2025)

A Laravel 13 app where users register, submit applications (tickets) and see only their own.
An admin sees all of them and changes their status. The UI is in Latvian.

How each OWASP risk is handled, where in the code and how to test it: open **/security** in the running app.

## Requirements

- PHP 8.4.1+ with `pdo_sqlite`, `mbstring`, `openssl`
- Composer 2
- Internet access (the password breach check calls Have I Been Pwned)

No Node.js or database server is needed: SQLite and one plain CSS file.

## Run locally

```bash
composer setup        # install, create .env, APP_KEY and the SQLite database
php artisan serve     # http://127.0.0.1:8000
```

Make yourself the first admin after registering:

```bash
php artisan app:make-admin you@example.com
```

After that an admin can give or remove the role on the **Administratori** page, confirming with
their own password. Nobody can remove their own role there; `--revoke` works on the command line.

## Tests and checks

```bash
php artisan test      # feature tests, including the security behaviour
composer run security # known vulnerabilities in dependencies
tail -f storage/logs/security-*.log
tail -f storage/logs/mail.log       # alert emails while MAIL_MAILER=log
```

## Project layout

| Path | Contents |
|---|---|
| `routes/web.php` | All routes and who may use them |
| `app/Http/Controllers` | Register, login, profile, tickets, admin tickets and administrators |
| `app/Policies/TicketPolicy.php` | Only the owner may view, edit or delete a ticket |
| `app/Models` | `User`, `Ticket` (encrypted columns) |
| `app/Http/Middleware/SecurityHeaders.php` | CSP and other headers |
| `app/Listeners/LogSecurityEvents.php` | Security log and failed-login alert |
| `app/Mail/RepeatedFailedLogins.php` | Alert email to admins after 10 failed logins a minute |
| `app/Providers/AppServiceProvider.php` | Password rules, rate limits, admin gate |
| `resources/views` | Blade templates |
| `tests/Feature` | Automated tests |

## Hosting

1. Point the web server's document root at `public/` (never the project root) and use HTTPS.
2. `composer install --no-dev --optimize-autoloader`
3. Copy `.env.example` to `.env` and set `APP_ENV=production`, `APP_URL=https://your-domain`,
   keep `APP_DEBUG=false`. Behind a reverse proxy also set `TRUSTED_PROXIES`.
   For security alert emails set `MAIL_MAILER=smtp` and the other `MAIL_*` values.
4. `php artisan key:generate` (once only), create `database/database.sqlite`,
   then `php artisan migrate --force` and `php artisan optimize`.
5. Make `storage/`, `bootstrap/cache/` and `database/` writable by the web server.

Keep a backup of `APP_KEY`: without it the encrypted ticket fields cannot be read.
The SQLite file must be on a persistent disk.

With `APP_ENV=production` the app forces HTTPS links, marks cookies `Secure`, rejects unknown
`Host` headers and blocks destructive database commands.
