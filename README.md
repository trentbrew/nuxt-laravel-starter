# 🚀 Laravel + Nuxt Starter

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12" />
  <img src="https://img.shields.io/badge/Nuxt-3-00DC82?style=for-the-badge&logo=nuxt.js&logoColor=white" alt="Nuxt 3" />
  <img src="https://img.shields.io/badge/Vue-3-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white" alt="Vue 3" />
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.4" />
  <img src="https://img.shields.io/badge/TypeScript-5-3178C6?style=for-the-badge&logo=typescript&logoColor=white" alt="TypeScript" />
</p>

A production-ready **monorepo starter template** combining Laravel 12 (backend API) and Nuxt 3 (frontend). Perfect for building modern full-stack applications with a clean separation of concerns.

## ✨ Features

- 🔥 **Laravel 12** - Latest PHP framework with modern features
- ⚡ **Nuxt 3** - The intuitive Vue framework
- 🔐 **Laravel Sanctum** - API authentication ready to go
- 🎨 **TypeScript** - Type-safe frontend development
- 🐳 **Docker Ready** - Easy containerization
- 📦 **Monorepo Structure** - Everything in one place
- 🚀 **Hot Module Replacement** - Fast development experience
- ✅ **CORS Configured** - Frontend & backend communication set up
- 📝 **Example Endpoints** - Get started quickly with working examples

## Project Structure

```
sandbox/
├── client-nuxt/          # Nuxt 3 frontend
└── api-laravel/          # Laravel 12 API backend
```

## Tech Stack

### Frontend (Nuxt)
- **Nuxt 3.19.3** - Vue.js framework
- **Vue 3.5.22** - Progressive JavaScript framework
- **TypeScript** - Type-safe development

### Backend (Laravel)
- **Laravel 12** - PHP framework
- **Laravel Sanctum** - API authentication
- **SQLite** - Database (default)
- **PHP 8.4.14** - Programming language

## 🚀 Quick Start

### Prerequisites

Make sure you have these installed:
- **Node.js** 18+ (for Nuxt)
- **PHP** 8.2+ (for Laravel)  
- **Composer** (for Laravel dependencies)
- **pnpm** (recommended) or npm/yarn

### Installation

**1. Clone the repository:**
```bash
git clone https://github.com/yourusername/laravel-nuxt-starter.git
cd laravel-nuxt-starter
```

**2. Install dependencies:**
```bash
npm install           # Install root dependencies
npm run setup         # Install both API and client dependencies
```

**3. Configure Laravel:**
```bash
cd api-laravel
cp .env.example .env
php artisan key:generate
php artisan migrate
cd ..
```

**4. Start development servers:**
```bash
npm run dev           # Starts both API (port 8000) and client (port 3000)
```

**That's it! 🎉** 
- API: http://127.0.0.1:8000
- Frontend: http://localhost:3000

### Alternative: Start Servers Separately

**Terminal 1 - Laravel API:**
```bash
npm run dev:api
```

**Terminal 2 - Nuxt Frontend:**
```bash
npm run dev:client
```

## API Endpoints

### Public Endpoints
- `GET /api/hello` - Test endpoint
  ```json
  {
    "message": "Hello from Laravel API!",
    "timestamp": "2025-10-27 19:38:57"
  }
  ```

### Protected Endpoints (requires authentication)
- `GET /api/user` - Get authenticated user

## Configuration

### Environment Variables

**Laravel (`.env`)**:
```env
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:3000
SANCTUM_STATEFUL_DOMAINS=localhost:3000
```

**Nuxt (`nuxt.config.ts`)**:
```typescript
runtimeConfig: {
  public: {
    apiBase: 'http://localhost:8000/api'
  }
}
```

## CORS Configuration

CORS is configured to allow requests from the Nuxt frontend:
- Laravel uses **Sanctum's stateful domains**
- Configured in `config/sanctum.php` and `.env`
- Frontend requests are automatically handled

## Development Workflow

### Creating New API Endpoints

1. Add routes in `api-laravel/routes/api.php`:
   ```php
   Route::get('/example', function () {
       return response()->json(['data' => 'example']);
   });
   ```

2. Call from Nuxt:
   ```typescript
   const config = useRuntimeConfig()
   const { data } = await useFetch(`${config.public.apiBase}/example`)
   ```

### Database Migrations

```bash
cd api-laravel
php artisan make:migration create_example_table
php artisan migrate
```

### Creating Models

```bash
cd api-laravel
php artisan make:model Example -m
```

## Authentication

Laravel Sanctum is installed and configured for API token authentication:

1. Add `HasApiTokens` trait to User model ✅
2. Use `auth:sanctum` middleware for protected routes
3. Frontend can authenticate using tokens or cookies

## 📜 Available Scripts

All scripts are run from the **root directory**:

| Command | Description |
|---------|-------------|
| `npm run dev` | Start both API and client in parallel |
| `npm run dev:api` | Start only Laravel API (port 8000) |
| `npm run dev:client` | Start only Nuxt frontend (port 3000) |
| `npm run build` | Build Nuxt for production |
| `npm run build:api` | Install Laravel production dependencies |
| `npm run setup` | Install all dependencies (API + client) |
| `npm run setup:api` | Set up Laravel (install, migrate, seed) |
| `npm run setup:client` | Install Nuxt dependencies |
| `npm run test` | Run all tests |
| `npm run test:api` | Run Laravel tests |
| `npm run test:client` | Run Nuxt tests |
| `npm run lint` | Lint frontend code |
| `npm run format` | Format code with Prettier |
| `npm run fresh` | Fresh database migration with seed |

## 🧪 Testing

**Test Laravel API:**
```bash
curl http://127.0.0.1:8000/api/hello
```

**Test Full Integration:**
Open http://localhost:3000 in your browser - you should see a success message with API response.

## Additional Resources

- [Nuxt Documentation](https://nuxt.com/docs)
- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Nuxt useFetch](https://nuxt.com/docs/api/composables/use-fetch)

## 🎯 Next Steps

- [ ] **Add Authentication** - Implement login/register with Sanctum
- [ ] **Create Models & Migrations** - Design your database schema
- [ ] **Build API Resources** - Create RESTful API endpoints
- [ ] **Add State Management** - Use Pinia for complex state
- [ ] **Implement UI Components** - Build your frontend with Vue components
- [ ] **Add Testing** - PHPUnit for Laravel, Vitest for Nuxt
- [ ] **Set Up CI/CD** - GitHub Actions, GitLab CI, or your preferred platform
- [ ] **Docker Configuration** - Add docker-compose.yml for production
- [ ] **Environment Management** - Set up staging/production environments

## ❓ Troubleshooting

### CORS Issues
- Ensure `SANCTUM_STATEFUL_DOMAINS` in `.env` includes your frontend URL
- Check that both servers are running on correct ports
- Clear browser cache and try again

### Port Already in Use
```bash
# macOS/Linux
lsof -ti:8000 | xargs kill -9  # Kill Laravel
lsof -ti:3000 | xargs kill -9  # Kill Nuxt

# Windows
netstat -ano | findstr :8000   # Find PID
taskkill /PID <PID> /F         # Kill process
```

### API Not Responding
- Verify Laravel server is running: `php artisan serve`
- Check Laravel logs: `tail -f api-laravel/storage/logs/laravel.log`
- Ensure `.env` file exists in `api-laravel/`
- Run `php artisan config:cache` to clear config cache

### Database Issues
```bash
cd api-laravel
php artisan migrate:fresh     # Reset database
php artisan migrate:fresh --seed  # Reset with seed data
```

### Nuxt Build Errors
```bash
cd client-nuxt
rm -rf .nuxt node_modules
pnpm install
```

## 🤝 Contributing

Contributions are welcome! Please read [CONTRIBUTING.md](CONTRIBUTING.md) for details.

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Built with [Laravel](https://laravel.com/)
- Built with [Nuxt](https://nuxt.com/)
- Inspired by modern full-stack development practices

## 📞 Support

If you found this helpful, please give it a ⭐️!

For issues and questions, please use the [GitHub Issues](https://github.com/yourusername/laravel-nuxt-starter/issues).

---

**Happy Coding! 🚀**
