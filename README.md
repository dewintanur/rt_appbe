RT Management Backend (Laravel)

Requirements 
Pastikan sudah terinstall:

* PHP >= 8.1
* Composer
* MySQL / MariaDB
* Git


1. Clone Repository

```bash
git clone https://github.com/dewintanur/rt_appbe.git
cd rt_appbe
```

---

 2. Install Dependency

```bash
composer install
```

---

3. Setup Environment

```bash
cp .env.example .env
```

---

 4. Generate App Key

```bash
php artisan key:generate
```

 5. Setup Database

Buat database baru di MySQL:

```sql
CREATE DATABASE rt_app;
```

Lalu edit file `.env`:

```env
DB_DATABASE=rt_app
DB_USERNAME=root
DB_PASSWORD=
```

 6. Migration

```bash
php artisan migrate
```

7. Storage Link (WAJIB untuk foto KTP)

```bash
php artisan storage:link
```

8. Jalankan Server

```bash
php artisan serve
```

Akses:
http://127.0.0.1:8000

---

 API Base URL

```bash
http://127.0.0.1:8000/api
```
