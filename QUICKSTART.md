# 🚀 Quick Start

Get up and running in 3 minutes!

## Prerequisites Check

```bash
# Check versions (all should be installed)
node --version    # Should be 18+
php --version     # Should be 8.2+
composer --version
pnpm --version    # Or npm
```

## Installation

```bash
# 1. Clone (or use this as template)
git clone https://github.com/yourusername/laravel-nuxt-starter.git
cd laravel-nuxt-starter

# 2. Install dependencies
npm install
npm run setup

# 3. Configure Laravel
cd api-laravel
cp .env.example .env
php artisan key:generate
php artisan migrate
cd ..

# 4. Start development
npm run dev
```

## Access

- **Frontend:** http://localhost:3000
- **API:** http://127.0.0.1:8000
- **Test Endpoint:** http://127.0.0.1:8000/api/hello

## File Structure

```
├── api-laravel/          # Laravel API backend
│   ├── app/              # Application code
│   ├── routes/           # API routes (routes/api.php)
│   ├── database/         # Migrations, seeds
│   └── .env              # Laravel config
│
├── client-nuxt/          # Nuxt frontend
│   ├── app.vue           # Main app file
│   ├── nuxt.config.ts    # Nuxt config
│   └── pages/            # Vue pages (auto-routing)
│
├── .github/              # GitHub templates & CI
├── package.json          # Root scripts
└── README.md             # Full documentation
```

## Common Commands

```bash
npm run dev              # Start both servers
npm run dev:api          # Laravel only
npm run dev:client       # Nuxt only
npm run fresh            # Reset database
```

## Create Your First Feature

### 1. Add API Endpoint

Edit `api-laravel/routes/api.php`:

```php
Route::get('/posts', function () {
    return response()->json([
        'posts' => [
            ['id' => 1, 'title' => 'Hello World']
        ]
    ]);
});
```

### 2. Call from Frontend

Edit `client-nuxt/app.vue`:

```vue
<script setup>
const config = useRuntimeConfig()
const { data } = await useFetch(`${config.public.apiBase}/posts`)
</script>

<template>
  <div>
    <h1>Posts</h1>
    <pre>{{ data }}</pre>
  </div>
</template>
```

### 3. See Result

Visit http://localhost:3000 - done! 🎉

## What's Next?

1. Read [README.md](README.md) for complete docs
2. Check [SETUP.md](SETUP.md) for detailed setup
3. See [CONTRIBUTING.md](CONTRIBUTING.md) for dev workflow
4. Build something awesome! 🚀
