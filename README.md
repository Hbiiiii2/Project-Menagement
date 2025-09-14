# Project Management System

A production-grade, modular, multi-tenant Project To-Do & Task Management web application that is ERP-ready. Built with Laravel 11, PostgreSQL, and Redis.

## Features

- Multi-tenant architecture with tenant isolation
- Role-based access control (RBAC)
- Project and task management with Kanban board
- Sprint planning and management
- Task comments, attachments, and checklists
- Activity audit trail
- Event-driven architecture with queued notifications
- API-first design with Sanctum authentication
- Redis-based caching
- Docker support

## Tech Stack

- Laravel 11 (PHP 8.2+)
- PostgreSQL
- Redis
- Blade + Alpine.js + Tailwind CSS
- Pest PHP for testing
- PHPStan and Laravel Pint for code quality

## Installation

1. Clone the repository
2. Copy `.env.example` to `.env`
3. Start Docker containers: `docker-compose up -d`
4. Install dependencies: `docker-compose exec app composer install`
5. Generate key: `docker-compose exec app php artisan key:generate`
6. Run migrations: `docker-compose exec app php artisan migrate`
7. Seed database: `docker-compose exec app php artisan db:seed`

## Usage

- Web Interface: http://localhost:8000
- API: http://localhost:8000/api
- Horizon Dashboard: http://localhost:8000/horizon
- Mailpit: http://localhost:8025

## Development

```bash
# Run tests
./vendor/bin/pest

# Code quality
./vendor/bin/pint --test
./vendor/bin/phpstan analyse

# Using Makefile
make help
make test
make ci
```

## License

MIT License