# 08 - Troubleshooting & Catatan Implementasi

Dokumen ini mengumpulkan potensi masalah yang terlihat dari kondisi kode saat ini, plus cara diagnosis cepat.

## 1) Tenant “Organization not found” padahal data ada

Kemungkinan penyebab:
- Backend menentukan tenant dari **host subdomain** (atau header `X-Tenant-Subdomain`), bukan dari parameter URL `{subdomain}`.
- Jika Anda memanggil API melalui host yang subdomain-nya bukan tenant (misal `api.cms-saas.local`), middleware bisa menganggap subdomain = `api`.

Solusi:
- Gunakan host tenant (contoh `demo.cms-saas.local`) saat memanggil `/api/...`, atau
- Sertakan header:

```bash
curl http://localhost:8000/api/demo \
  -H "X-Tenant-Subdomain: demo"
```

## 2) Endpoint API public error karena class controller tidak ditemukan

Catatan implementasi saat ini:
- `backend/routes/api.php` mengimpor `App\Http\Controllers\Api\PublicApiController`.
- File yang ada di folder controller bernama `TenantApiController.php`, tetapi class di dalamnya bernama `PublicApiController`.
- Pada autoload PSR-4, **nama file seharusnya mengikuti nama class** agar bisa ditemukan.

Gejala:
- Error semacam “Class App\Http\Controllers\Api\PublicApiController not found”.

Aksi perbaikan (direkomendasikan):
- Rename file `TenantApiController.php` menjadi `PublicApiController.php`, atau sesuaikan class name + route import.

## 3) Next.js API route lokal tidak pernah terpanggil

Catatan implementasi:
- Ada route Next: `frontend/src/app/api/ai/chat/route.ts`
- Tetapi `frontend/next.config.js` menambahkan rewrite untuk seluruh `/api/:path*` ke backend.

Gejala:
- Request ke `/api/ai/chat` tidak masuk ke Next route, tapi di-proxy ke backend.

Solusi:
- Jika ingin memakai Next route sebagai proxy, pertimbangkan pengecualian rewrite untuk `/api/ai/*`, atau pindahkan route ke prefix lain (misal `/internal-api/*`).

## 4) `NEXT_PUBLIC_API_URL` pada Docker Compose mengarah ke `localhost`

Catatan implementasi:
- Di dalam container frontend, `localhost` berarti container itu sendiri, bukan container backend.

Solusi:
- Untuk komunikasi antar container, gunakan hostname service Docker:
  - `http://app:8000`

## 5) Halaman `/register` tidak ada

Catatan implementasi:
- Landing page (`frontend/src/app/page.tsx`) menaut ke `/register`, namun folder/route tersebut tidak ditemukan.

Solusi:
- Tambahkan route `src/app/register/page.tsx` atau ubah link agar sesuai dengan implementasi yang tersedia.

## 6) Multi-tenant “berbasis subdomain” belum sepenuhnya terpasang di frontend

Catatan implementasi:
- Frontend tenant menggunakan route segment `/(public)/[subdomain]` (contoh URL: `/demo`).
- Jika targetnya adalah URL berbasis host subdomain (`demo.domain.tld`), perlu mekanisme tambahan di frontend:
  - membaca host di server (request headers),
  - memetakan ke tenant,
  - dan merender tenant tanpa perlu path `/[subdomain]`.

Solusi (arah pengembangan):
- Implementasi middleware Next.js (`middleware.ts`) untuk rewrite berdasarkan host, atau
- Buat halaman root `/` membaca host dan fetch tenant data sesuai host.

