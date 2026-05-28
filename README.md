# Pinjam Ruang

Aplikasi web **Sistem Peminjaman Ruangan** yang memudahkan proses booking ruang rapat, kelas, atau aula secara online — lengkap dengan panel admin untuk persetujuan dan monitoring.

## Tech Stack

- **Laravel 12**
- **MySQL**
- **Tailwind CSS**

---

## Instalasi

```bash
git clone <url-repository>
cd pinjam-ruang
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`, lalu jalankan:

```bash
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## Default Credentials

**Admin:**

| Field    | Value               |
|----------|---------------------|
| Email    | admin@example.com   |
| Password | password            |

---

## Screenshot

### Halaman Utama (User)

![Home](Docs/Screenshot/Home.png)

### Dashboard Admin

![Dashboard](Docs/Screenshot/Dashboard.png)

---

## Lisensi

[MIT](https://opensource.org/licenses/MIT)
