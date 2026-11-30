# JM Enterprises — install and run

Office CRM for JM Enterprises (Mohali). Laravel 13, PHP 8.3, MySQL. Staff only: the owner and recruiters sign in from the office. Candidates and employers do not get a login.

The app folder is `C:\xampp\htdocs\ajitgarh-laravel`.

## Sign in

Open [http://127.0.0.1:8090/login](http://127.0.0.1:8090/login) after both programs below are running.

| Who | Name | Email | Password |
| --- | --- | --- | --- |
| Owner | Office Owner | `owner@ajitgarh.test` | `officepass` |
| Recruiter | Simran Kaur | `simran@ajitgarh.test` | `recruiter1` |

The owner can open Staff and change the agency name, city, phone, and RA licence. A recruiter can work candidates, employers, demands, placements, documents, follow-ups, and receipts. Staff is owner-only.

Change these passwords from **Settings** after the first real use. These are local office passwords stored in MySQL.

## Start it on this PC

Two programs have to be running: MySQL on port **3307**, then the Laravel site on port **8090**.

### 1. MySQL

This CRM uses its own MySQL data folder, not the Windows MySQL service on port 3306.

```bat
"C:\Program Files\MySQL\MySQL Server 8.0\bin\mysqld.exe" --datadir=C:\Users\Dinesh\AppData\Local\ajitgarh-mysql --basedir="C:\Program Files\MySQL\MySQL Server 8.0" --port=3307 --bind-address=127.0.0.1 --mysqlx=0 --console
```

Leave that window open. The database name is `ajitgarh_crm`. The user is `root` with an empty password. It only listens on `127.0.0.1`.

### 2. Laravel

`php` is not on the system PATH. Use the portable PHP 8.3 folder.

```bat
set PATH=C:\Users\Dinesh\AppData\Local\php-8.3;%PATH%
cd /d C:\xampp\htdocs\ajitgarh-laravel
php artisan serve --host=127.0.0.1 --port=8090
```

Leave that window open. Sign in at [http://127.0.0.1:8090/login](http://127.0.0.1:8090/login).

Stop either program with Ctrl+C in its window.

## What is already set up

- PHP `8.3` at `C:\Users\Dinesh\AppData\Local\php-8.3\php.exe`
- Composer at `C:\ProgramData\ComposerSetup\bin\composer.bat`
- MySQL 8.0 at `C:\Program Files\MySQL\MySQL Server 8.0`
- Database `ajitgarh_crm` on `127.0.0.1:3307`, with the office tables and sample records
- `.env` already points at that database (`DB_PORT=3307`, `DB_DATABASE=ajitgarh_crm`, `DB_USERNAME=root`, empty `DB_PASSWORD`)
- Sessions, cache, and the queue use files on disk (`SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`)
- Uploaded passport, photo, and other files are in `storage\app\office-uploads`

`php artisan migrate` is safe on this database. If the `users` table already exists, the migration leaves the data in place.

## Install from scratch

Use this only on a new machine, or if `vendor` is missing.

1. Install PHP 8.3 with these extensions enabled: `mbstring`, `fileinfo`, `openssl`, `pdo_mysql`, `curl`. Set `date.timezone = Asia/Kolkata`.
2. Install [Composer](https://getcomposer.org/).
3. Install MySQL 8 and create an empty database named `ajitgarh_crm`.
4. In `C:\xampp\htdocs\ajitgarh-laravel`:

```bat
set PATH=C:\Users\Dinesh\AppData\Local\php-8.3;%PATH%
composer install
copy .env.example .env
php artisan key:generate
```

5. Edit `.env`:

```env
APP_NAME="JM Enterprises"
APP_URL=http://127.0.0.1:8090
APP_TIMEZONE=Asia/Kolkata

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=ajitgarh_crm
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
QUEUE_CONNECTION=sync
CACHE_STORE=file
```

Use port `3306` and a real password if that is how MySQL is installed on the new machine. Put the same values in `DB_PORT` and `DB_PASSWORD`.

6. Create the tables:

```bat
php artisan migrate
```

A brand-new database has empty tables and no staff logins. The emails in the table above exist only in the database already on this PC. On a new database, insert an owner before anyone can sign in (password is bcrypt):

```sql
INSERT INTO settings (skey, svalue) VALUES
  ('agency_name', 'JM Enterprises'),
  ('city', 'Mohali'),
  ('phone', ''),
  ('ra_licence', '');

INSERT INTO users (name, email, password_hash, role, active, created_at) VALUES
  ('Office Owner', 'owner@ajitgarh.test', '$2y$12$replace_with_a_real_bcrypt_hash', 'owner', 1, NOW());
```

Generate the hash with:

```bat
php -r "echo password_hash('officepass', PASSWORD_BCRYPT), PHP_EOL;"
```

7. Start the site:

```bat
php artisan serve --host=127.0.0.1 --port=8090
```

## Office settings already stored

| Setting | Value |
| --- | --- |
| Agency | JM Enterprises |
| City | Mohali |
| Phone | 0172-5000000 |
| RA licence | RA-TEST-1001 |

Change these under **Settings** after sign-in. The header shows the licence as stored. If the value already starts with `RA`, the app does not add a second `RA`.
