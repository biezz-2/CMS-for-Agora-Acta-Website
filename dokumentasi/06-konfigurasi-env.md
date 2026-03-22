# 06 - Konfigurasi & Environment

Dokumen ini merangkum environment variable yang relevan dan cara menyiapkan config untuk local maupun Docker.

## Backend (`backend/.env`)

Mulai dari template:

```bash
cd backend
cp .env.example .env
```

Minimal konfigurasi database:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cms_saas
DB_USERNAME=...
DB_PASSWORD=...
```

Catatan:
- Token admin menggunakan Sanctum dan disimpan di tabel `personal_access_tokens`.
- AI key Gemini disimpan per tenant di DB (`tenants.gemini_api_key`) dan dikelola via endpoint settings AI.

## Frontend (`frontend/.env.local`)

Mulai dari template:

```bash
cd frontend
cp .env.example .env.local
```

Minimal:

```env
NEXT_PUBLIC_API_URL=http://localhost:8000
```

Penting:
- Semua env dengan prefix `NEXT_PUBLIC_` akan *terekspos ke browser*. Karena itu:
  - jangan taruh secret di `NEXT_PUBLIC_*`.
  - API key Gemini idealnya tetap berada di backend (per tenant), bukan di frontend.

## Konfigurasi Proxy API (Next.js)

`frontend/next.config.js` memiliki rewrite:
- `/api/:path*` → `${NEXT_PUBLIC_API_URL}/api/:path*`

Ini membuat frontend bisa memanggil `/api/...` tanpa hardcode domain backend (tergantung cara deploy).

## Docker Compose

File `docker-compose.yml` menyiapkan:
- `app` (Laravel) expose `8000`
- `frontend` (Next) expose `3000`
- `db` (MySQL) expose `3306`
- `nginx` expose `80/443`

Catatan penting untuk dev container:
- `NEXT_PUBLIC_API_URL` untuk container frontend idealnya menunjuk ke backend via network (contoh: `http://app:8000`), bukan `http://localhost:8000`.
- Detail ini dibahas di [Troubleshooting](./08-troubleshooting.md).

