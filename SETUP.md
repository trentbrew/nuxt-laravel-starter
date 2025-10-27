# Setup Guide for Laravel + Nuxt Starter

This guide will walk you through the complete setup process.

## Initial Setup

### 1. Install Root Dependencies

Install the monorepo management tools:

```bash
npm install
```

This installs:
- `concurrently` - Run multiple commands in parallel
- `prettier` - Code formatting

### 2. Set Up Laravel Backend

```bash
cd api-laravel
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
cd ..
```

### 3. Set Up Nuxt Frontend

```bash
cd client-nuxt
pnpm install
cd ..
```

## Running the Development Servers

### Option 1: Both Servers at Once (Recommended)

```bash
npm run dev
```

This will start:
- Laravel API at http://127.0.0.1:8000
- Nuxt frontend at http://localhost:3000

### Option 2: Separate Terminals

**Terminal 1 - Laravel:**
```bash
npm run dev:api
```

**Terminal 2 - Nuxt:**
```bash
npm run dev:client
```

## Git Setup

Initialize the repository and make your first commit:

```bash
# Initialize git
git init

# Add all files
git add .

# Make initial commit
git commit -m "Initial commit: Laravel + Nuxt monorepo starter"

# Add your remote (replace with your repo URL)
git remote add origin https://github.com/yourusername/laravel-nuxt-starter.git

# Push to GitHub
git branch -M main
git push -u origin main
```

## GitHub Repository Setup

### 1. Create a New Repository on GitHub

1. Go to https://github.com/new
2. Repository name: `laravel-nuxt-starter` (or your preferred name)
3. Description: "A modern full-stack starter template with Laravel 12 and Nuxt 3"
4. Choose Public or Private
5. **DO NOT** initialize with README, .gitignore, or license (we already have these)
6. Click "Create repository"

### 2. Push Your Code

Follow the commands shown by GitHub, or use the git commands above.

### 3. Set Up Repository Settings (Optional)

**Topics/Tags:** Add relevant tags for discoverability:
- `laravel`
- `nuxt`
- `vue`
- `fullstack`
- `api`
- `spa`
- `monorepo`
- `starter-template`

**About:** Add a short description and website URL (if you have a demo)

## Customization

### Update Repository URLs

Update these files with your actual repository URL:

1. **package.json** - Update `repository.url`
2. **README.md** - Update all GitHub links
3. **CONTRIBUTING.md** - Update issue links

### Update Author Information

1. **package.json** - Update `author` field
2. **LICENSE** - Update copyright year and name

### Environment Variables

**Laravel (.env):**
- Update `APP_NAME` to your project name
- Update `FRONTEND_URL` if deploying to production
- Configure database connection for production

**Nuxt:**
- Update `nuxt.config.ts` with production API URL when deploying

## Verification

Test that everything works:

```bash
# Test Laravel API
curl http://127.0.0.1:8000/api/hello

# Open Nuxt frontend
open http://localhost:3000
```

You should see:
- JSON response from the API endpoint
- Nuxt page showing successful connection to Laravel

## Next Steps

1. ✅ Set up is complete!
2. Read the [README.md](README.md) for full documentation
3. Check out [CONTRIBUTING.md](CONTRIBUTING.md) to understand the development workflow
4. Start building your features!

## Common Issues

### Port conflicts
If ports 3000 or 8000 are already in use:
```bash
# macOS/Linux
lsof -ti:8000 | xargs kill -9
lsof -ti:3000 | xargs kill -9
```

### Composer issues
Make sure Composer is installed:
```bash
composer --version
```

If not installed, visit: https://getcomposer.org/download/

### pnpm not found
Install pnpm globally:
```bash
npm install -g pnpm
```

Or use npm instead:
```bash
cd client-nuxt
npm install
npm run dev
```

## Support

For issues and questions:
- Open an issue on GitHub
- Check the troubleshooting section in [README.md](README.md)
