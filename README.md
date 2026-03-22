# CMS SaaS Platform

A multi-tenant CMS SaaS platform for building organization profile websites with AI assistance.

## Features

- **Multi-Tenant Architecture**: Each organization gets their own subdomain and admin panel
- **Content Management**: Full CRUD for Hero, Vision/Mission, Organization, Programs, Gallery, FAQ
- **3D Globe**: Interactive globe visualization using COBE library
- **AI Assistant**: Google Gemini-powered chat widget for each website
- **Theme Customization**: Per-tenant color and branding customization
- **FilamentPHP Admin**: Beautiful admin panel built with FilamentPHP v3

## Tech Stack

### Backend
- Laravel 11 (PHP 8.2+)
- FilamentPHP v3
- MySQL/PostgreSQL
- JWT Authentication (Sanctum)

### Frontend
- Next.js 15 (App Router)
- React 19
- Tailwind CSS
- Framer Motion
- COBE (3D Globe)
- Google Gemini SDK

## Quick Start

### Prerequisites
- Docker & Docker Compose
- Node.js 20+
- PHP 8.2+ (for local development without Docker)

### Using Docker (Recommended)

1. Clone the repository:
```bash
git clone <repository-url>
cd cms-saas
```

2. Start the containers:
```bash
docker-compose up -d
```

3. Run migrations:
```bash
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
```

4. Access the application:
- Frontend: http://localhost:3000
- Backend API: http://localhost:8000
- Admin Panel: http://localhost:8000/admin

### Local Development

#### Backend
```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

#### Frontend
```bash
cd frontend
cp .env.example .env.local
npm install
npm run dev
```

## API Endpoints

### Public API
```
GET  /api/{subdomain}              - Get all tenant data
GET  /api/{subdomain}/settings      - Get tenant settings
GET  /api/{subdomain}/hero         - Get hero section
GET  /api/{subdomain}/vision-mission - Get vision & mission
GET  /api/{subdomain}/organization - Get organization members
GET  /api/{subdomain}/programs     - Get work programs
GET  /api/{subdomain}/gallery      - Get gallery items
GET  /api/{subdomain}/globe-locations - Get globe locations
GET  /api/{subdomain}/faqs         - Get FAQs
POST /api/{subdomain}/ai/chat       - AI chat endpoint
```

### Authentication
```
POST /api/auth/register            - Register new tenant
POST /api/auth/login               - Login
POST /api/auth/logout              - Logout
GET  /api/auth/me                  - Get current user
```

### Admin API (Requires Auth)
```
GET    /api/admin/dashboard         - Dashboard stats
CRUD   /api/admin/hero             - Manage hero sections
CRUD   /api/admin/vision-mission   - Manage vision/mission
CRUD   /api/admin/organization     - Manage organization members
CRUD   /api/admin/programs         - Manage programs
CRUD   /api/admin/gallery          - Manage gallery
CRUD   /api/admin/globe-locations  - Manage globe locations
CRUD   /api/admin/faqs             - Manage FAQs
PUT    /api/admin/settings          - Update settings
PUT    /api/admin/settings/theme    - Update theme
```

## Configuration

### Environment Variables

#### Backend (.env)
```env
APP_NAME="CMS SaaS"
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cms_saas
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY=your_gemini_api_key
```

#### Frontend (.env.local)
```env
NEXT_PUBLIC_API_URL=http://localhost:8000
NEXT_PUBLIC_GEMINI_API_KEY=your_gemini_api_key
```

## Deployment

### Vercel (Frontend)
1. Connect your GitHub repository
2. Set environment variables
3. Deploy

### Laravel Forge (Backend)
1. Create new site
2. Connect repository
3. Configure environment
4. Deploy

### Docker (Self-hosted)
```bash
docker-compose -f docker-compose.yml up -d
```

## License

MIT License
