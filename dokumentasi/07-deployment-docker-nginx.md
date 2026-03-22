# 07 - Deployment (Docker, Nginx)

Dokumen ini menjelaskan cara menjalankan stack menggunakan Docker Compose dan bagaimana Nginx memetakan request.

## Docker Compose (Full Stack)

Jalankan dari root project `cms-saas/`:

```bash
docker-compose up -d
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
```

Service yang tersedia:
- `app`: Laravel API (port host `8000`)
- `frontend`: Next.js (port host `3000`)
- `db`: MySQL (port host `3306`)
- `nginx`: reverse proxy (port host `80`, `443`)

## Nginx Routing

Konfigurasi ada di:
- `nginx/nginx.conf`
- `nginx/conf.d/frontend.conf`
- `nginx/conf.d/api.conf`

### Frontend vhost + wildcard subdomain

`frontend.conf` mendefinisikan:
- `server_name cms-saas.local;`
- `server_name *.cms-saas.local;`

Route:
- `location /` → proxy ke Next.js container (`frontend:3000`)
- `location /api/` → proxy ke Laravel container (`app:8000`)

### API vhost (opsional)

`api.conf` mendefinisikan:
- `server_name api.cms-saas.local;`
- `location /` → proxy ke Laravel container (`app:8000`)

## Setup Hostname untuk Dev Lokal

Agar wildcard subdomain bisa dicoba di browser, tambahkan mapping pada file hosts (contoh):

```text
127.0.0.1 cms-saas.local
127.0.0.1 demo.cms-saas.local
127.0.0.1 api.cms-saas.local
```

Catatan:
- File hosts tidak mendukung wildcard, jadi Anda perlu menambahkan subdomain yang ingin diuji satu per satu (demo, sekolah-a, org-b, dst).

## Pola Akses yang Direkomendasikan

Untuk meminimalkan mismatch tenant context di backend:
- Akses tenant lewat host subdomain: `http://demo.cms-saas.local`
- Akses API lewat path `/api/...` pada host yang sama (karena Nginx mem-proxy `/api/`):
  - `GET http://demo.cms-saas.local/api/demo`

Jika tidak menggunakan Nginx / wildcard host, gunakan header:
- `X-Tenant-Subdomain: demo`

