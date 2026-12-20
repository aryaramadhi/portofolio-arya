# Arya-Portfolio

Personal portfolio website & Admin CMS berbasis **Laravel**, **Tailwind CSS**, dan **MySQL** untuk menampilkan proyek, kategori, teknologi, keahlian, dan pesan kontak.

## Video UAS
- Video demo UAS: `<isi-link-youtube-atau-gdrive-setelah-upload>`

## Fitur Utama
- Halaman publik: Home, About, Skills, Projects (search, filter kategori, pagination server-side 6 item/halaman), Project Detail, dan Contact.
- Admin CMS terproteksi (`auth`): Dashboard, CRUD Projects, Categories, Technologies, Skills, dan Messages.
- REST API publik (`/api/items`, `/api/items/{slug}`, `/api/categories`, `/api/tags`).
- Rate limiting (`throttle:3,1` pada `POST /contact` dan `throttle:60,1` pada `/api/*`).
- Caching daftar kategori dan teknologi (`Cache::remember` + `Cache::forget`).
- Queue berbasis database (`SendContactNotificationJob`) dengan dukungan `queue:work`, `queue:failed`, dan `queue:retry`.
- 8+ Feature Test otomatis (`php artisan test`).

## Instalasi Lokal
1. Clone repository & install dependency:
   ```bash
   composer install
   npm install && npm run build
   ```
2. Salin `.env.example` menjadi `.env`, sesuaikan konfigurasi database, dan set `QUEUE_CONNECTION=database`.
3. Generate key, migrasi, seeding, dan storage link:
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan db:seed --class=DemoProjectsSeeder
   php artisan storage:link
   ```
4. Jalankan server & queue worker:
   ```bash
   php artisan serve
   php artisan queue:work
   ```

## Akun Admin Contoh
- URL Login: `/admin/login`
- Sesuaikan dengan user yang dibuat oleh seeder lokal (jangan menyimpan password asli production di repository).

## Daftar Endpoint API
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/items` | Daftar proyek (paginated, JSON Resource) |
| GET | `/api/items/{slug}` | Detail proyek berdasarkan slug |
| GET | `/api/categories` | Daftar kategori (cached) |
| GET | `/api/tags` | Daftar teknologi/tag (cached) |

## ERD
```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : has
    PROJECTS }o--o{ TECHNOLOGIES : uses
    CATEGORIES {
        bigint id PK
        string name
        string slug
    }
    PROJECTS {
        bigint id PK
        bigint category_id FK
        string title
        string slug
        text summary
        longtext description
        string thumbnail
        string status
        boolean is_featured
    }
    TECHNOLOGIES {
        bigint id PK
        string name
        string slug
    }
    MESSAGES {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
```

## Deployment (Docker Compose)
```bash
docker compose up -d
docker compose ps
```

## Pengujian
```bash
php artisan test
```