# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

SSPanel-UIM is a PHP-based multi-purpose proxy service management system designed for Shadowsocks(2022) / V2Ray / Trojan / TUIC protocols, providing comprehensive user management, node management, financial system, subscription services, and deep LLM integration for intelligent ticket replies.

## Common Commands

### Dependencies
```bash
# Install dependencies
composer install

# Windows development (ignore ext-posix requirement)
composer run install-dev-windows

# Update dependencies
composer update
```

### Database Migration
```bash
# Migrate to latest version
php xcat Migration latest

# Create new database from scratch
php xcat Migration new

# Migrate to specific version
php xcat Migration <version>
```

### CLI Tools (xcat)
```bash
# List all available commands
php xcat

# Run scheduled tasks (should be run every 5 minutes via cron)
php xcat Cron

# Create admin account
php xcat Tool createAdmin <email> <password>

# Import settings from config/settings.json
php xcat Tool importSetting

# Reset all user bandwidth
php xcat Tool resetBandwidth

# Update GeoIP2 database
php xcat Tool updateGeoIP2
```

### Testing & Code Quality
```bash
# Run all PHPUnit tests
./vendor/bin/phpunit

# Run a single test file
./vendor/bin/phpunit tests/Path/To/Test.php

# Run PHP Insights (static analysis)
./vendor/bin/phpinsights

# Fix automatically fixable issues
./vendor/bin/phpinsights fix
```

## Architecture

### Directory Structure
- `src/` - Main application source code (PSR-4 autoloading: `App\` namespace)
  - `Controllers/` - HTTP request handlers organized by role (Admin/, User/, WebAPI/, etc.)
  - `Services/` - Business logic layer (Payment, Mail, LLM, Cron, Subscribe, etc.)
  - `Models/` - Eloquent ORM models
  - `Middleware/` - HTTP middleware for authentication/authorization
  - `Command/` - CLI commands invoked via `xcat` script
  - `Utils/` - Helper utilities (Cookie, Hash, Tools, etc.)
- `app/`
  - `routes.php` - All route definitions
  - `predefine.php` - Predefined constants and bootstrap
- `config/` - Configuration files
- `database/` or `db/` - Database migration files
- `public/` - Web root with `index.php` entry point
  - `index.php` - Application entry point
  - `assets/` - Static assets (CSS, JS)
  - `theme/` - Frontend themes
- `resources/views/` - Smarty/Twig templates
- `storage/` - Cache, GeoIP databases, logs
- `tests/` - PHPUnit tests

### Key Technologies
- **Framework**: Slim 4 HTTP framework
- **ORM**: Illuminate Database (Laravel Eloquent)
- **Templates**: Smarty 5 and Twig 3
- **Database**: MariaDB 10.11+ / MySQL 8.0+
- **Cache**: Redis 7.0+
- **PHP**: 8.2+ with OPcache + JIT recommended

### Design Patterns

**Models**: All models extend `App\Models\Model` which extends Eloquent with:
- `$timestamps = false` (no auto timestamps)
- `$guarded = []` (mass assignment allowed for all fields)

**Controllers**: All controllers extend `App\Controllers\BaseController` which provides:
- `$this->user` - Current authenticated user
- `$this->view()` - Get Smarty template engine instance
- `$this->twig()` - Get Twig template engine instance
- `$this->antiXss` - Anti-XSS protection utility

**Middleware**: Authentication/authorization middleware:
- `User` - Requires authenticated user
- `Admin` - Requires admin privileges
- `Guest` - Only for unauthenticated users
- `NodeToken` / `NodeApi` - Validates node API authentication
- `UserApi` / `AdminApi` - API authentication

**Services**: Business logic is encapsulated in service classes:
- `Payment` - Payment gateway orchestration
  - `Gateway/` - Individual payment gateway implementations (Alipay, PayPal, Stripe, Cryptomus, etc.)
- `Mail` - Email delivery
  - `Mail/` - Individual mail driver implementations (SMTP, SendGrid, Mailgun, etc.)
- `LLM` - Large language model integration
  - `LLM/` - Individual LLM provider implementations (OpenAI, Anthropic, Google AI, etc.)
- `Subscribe` - Subscription generation for different client formats
- `Cron` - Scheduled task processing
- `Boot` - Application bootstrap

### Configuration
- Environment/site configuration stored in `config/.config.php` accessible via `$_ENV`
- Dynamic settings stored in database accessed via `Config::obtain('setting_name')`

### Node API
The `/mod_mu` endpoint group provides communication between the panel and proxy nodes:
- `GET /mod_mu/users` - Fetch user list for node
- `POST /mod_mu/users/traffic` - Report user traffic usage
- `POST /mod_mu/users/aliveip` - Report online IPs
- `GET /mod_mu/nodes/{id}/info` - Get node configuration

Nodes authenticate using the `muKey`.

## Coding Standards

- Follow PSR-12 coding style
- Use `declare(strict_types=1)` at the top of all PHP files
- Use proper type hints for function parameters and return types
- Pull requests should be submitted to the `dev` branch
