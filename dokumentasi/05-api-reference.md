# 05 - API Reference

Dokumen ini memuat ringkasan endpoint yang tersedia di `backend/routes/api.php`.

## Base URL

Saat development lokal (tanpa reverse proxy):
- Backend: `http://localhost:8000`

Jika memakai Nginx container (disarankan untuk wildcard subdomain lokal):
- Frontend vhost: `http://cms-saas.local`
- Tenant example: `http://demo.cms-saas.local`
- API vhost: `http://api.cms-saas.local` (lihat catatan tenant context di bawah)

## Tenant Context

Backend menentukan tenant dengan urutan:
1. subdomain dari `Host` (contoh: `demo.cms-saas.local` → `demo`)
2. fallback header: `X-Tenant-Subdomain: demo`

Penting:
- Parameter route `{subdomain}` di URL bukan sumber utama tenant context (tenant diambil dari host/header).
- Untuk menghindari mismatch, pastikan host subdomain dan `{subdomain}` selaras, atau gunakan header `X-Tenant-Subdomain`.

## Format Respons (Umum)

- Sukses:
  - `success: true`
  - `data: ...`
- Gagal:
  - `success: false`
  - `error: string` atau `errors: object`

## Autentikasi (Sanctum)

Untuk endpoint admin, gunakan:
- `Authorization: Bearer <token>`

Token didapat dari:
- `POST /api/auth/register`
- `POST /api/auth/login`

## Public API (Tanpa Auth)

### Ambil semua data tenant
- `GET /api/{subdomain}`

### Ambil settings tenant
- `GET /api/{subdomain}/settings`

### Ambil section konten
- `GET /api/{subdomain}/hero`
- `GET /api/{subdomain}/vision-mission`
- `GET /api/{subdomain}/organization`
- `GET /api/{subdomain}/programs`
- `GET /api/{subdomain}/gallery`
- `GET /api/{subdomain}/globe-locations`
- `GET /api/{subdomain}/faqs`

### AI Chat (Publik)
- `POST /api/{subdomain}/ai/chat`

Body:

```json
{
  "message": "Halo, siapa kamu?",
  "history": [
    { "role": "user", "content": "..." },
    { "role": "model", "content": "..." }
  ]
}
```

## Auth API

### Register
- `POST /api/auth/register`

Body (JSON):

```json
{
  "name": "Organisasi A",
  "subdomain": "demo",
  "admin_name": "Admin Demo",
  "admin_email": "admin@demo.test",
  "password": "password123",
  "password_confirmation": "password123"
}
```

Contoh curl:

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Organisasi A","subdomain":"demo","admin_name":"Admin Demo","admin_email":"admin@demo.test","password":"password123","password_confirmation":"password123"}'
```

### Login
- `POST /api/auth/login`

Body (JSON):

```json
{ "subdomain": "demo", "email": "admin@demo.test", "password": "password123" }
```

### Logout
- `POST /api/auth/logout` (Bearer token)

### Me
- `GET /api/auth/me` (Bearer token)

## Admin API (Butuh Bearer Token)

Semua endpoint admin berada di bawah `/api/admin/*`.

### Dashboard
- `GET /api/admin/dashboard`

### Hero
- `GET /api/admin/hero`
- `POST /api/admin/hero`
- `PUT /api/admin/hero/{id}`
- `DELETE /api/admin/hero/{id}`

### Vision/Mission
- `GET /api/admin/vision-mission`
- `POST /api/admin/vision-mission`
- `PUT /api/admin/vision-mission/{id}`
- `DELETE /api/admin/vision-mission/{id}`

### Organization Members
- `GET /api/admin/organization`
- `POST /api/admin/organization`
- `PUT /api/admin/organization/{id}`
- `DELETE /api/admin/organization/{id}`

Upload foto menggunakan `multipart/form-data` dengan field `photo`.

### Programs
- `GET /api/admin/programs`
- `POST /api/admin/programs`
- `PUT /api/admin/programs/{id}`
- `DELETE /api/admin/programs/{id}`

Upload gambar menggunakan `multipart/form-data` dengan field `image`.

### Gallery
- `GET /api/admin/gallery`
- `POST /api/admin/gallery`
- `PUT /api/admin/gallery/{id}`
- `DELETE /api/admin/gallery/{id}`

Upload file menggunakan `multipart/form-data` dengan field `file`.

### Globe Locations
- `GET /api/admin/globe-locations`
- `POST /api/admin/globe-locations`
- `PUT /api/admin/globe-locations/{id}`
- `DELETE /api/admin/globe-locations/{id}`

### FAQs
- `GET /api/admin/faqs`
- `POST /api/admin/faqs`
- `PUT /api/admin/faqs/{id}`
- `DELETE /api/admin/faqs/{id}`

### Settings
- `GET /api/admin/settings`
- `PUT /api/admin/settings`
- `PUT /api/admin/settings/theme`
- `GET /api/admin/settings/ai`
- `PUT /api/admin/settings/ai`

## Contoh Request Admin (Dengan Tenant Header)

Jika Anda tidak memakai wildcard subdomain host, sertakan header tenant:

```bash
TOKEN="paste_token_here"

curl -X GET http://localhost:8000/api/admin/dashboard \
  -H "Authorization: Bearer $TOKEN" \
  -H "X-Tenant-Subdomain: demo"
```

