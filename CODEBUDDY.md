# CODEBUDDY.md

This file provides guidance to CodeBuddy Code when working with code in this repository.

## Project Overview

SSPanel-UIM is a PHP-based proxy service management system for Shadowsocks(2022), V2Ray, Trojan, and TUIC protocols. It provides user management, node management, payment integration, and subscription services.

## Common Commands

### Development Setup
```bash
# Install dependencies
composer install

# Windows development (ignore ext-posix requirement)
composer run install-dev-windows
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
# Run scheduled tasks (every 5 minutes)
php xcat Cron

# Create admin account
php xcat Tool createAdmin <email> <password>

# Import settings from config/settings.json
php xcat Tool importSetting

# Reset all user bandwidth
php xcat Tool resetBandwidth

# Generate UUIDs for all users
php xcat Tool generateUUID

# Update GeoIP2 database
php xcat Tool updateGeoIP2

# List all available commands
php xcat
```

### Testing & Code Quality
```bash
# Run PHPUnit tests
./vendor/bin/phpunit

# Run PHP Insights (static analysis)
./vendor/bin/phpinsights
```

## Architecture

### Directory Structure
- `src/` - Main application source code (PSR-4 autoloading: `App\` namespace)
  - `Controllers/` - HTTP request handlers organized by role (Admin/, User/, Api/, WebAPI/)
  - `Services/` - Business logic layer
  - `Models/` - Eloquent ORM models (extend `App\Models\Model`)
  - `Middleware/` - HTTP middleware (Admin, User, Guest, NodeToken)
  - `Command/` - CLI commands invoked via `xcat`
  - `Utils/` - Helper utilities
- `app/routes.php` - Route definitions using Slim Framework
- `config/` - Configuration files
  - `.config.php` - Main config (database, Redis, site settings)
  - `appprofile.php` - Application profile settings
  - `settings.json` - Database-stored settings schema
- `db/migrations/` - Database migration files
- `public/` - Web root with `index.php` entry point
- `resources/views/` - Smarty/Twig templates
- `storage/` - Framework cache, GeoIP databases

### Key Framework Components
- **Router**: Slim 4 Framework (`Slim\App`)
- **ORM**: Illuminate Database (Laravel's Eloquent)
- **Templates**: Smarty 5 and Twig 3
- **HTTP**: PSR-7 request/response handling

### Model Pattern
All models extend `App\Models\Model` which extends Eloquent:
```php
abstract class Model extends EloquentModel
{
    public $timestamps = false;
    protected $guarded = [];
}
```

### Controller Pattern
Controllers extend `BaseController` which provides:
- `$this->user` - Current authenticated user
- `$this->view()` - Smarty instance
- `$this->twig()` - Twig instance
- `$this->antiXss` - AntiXSS helper

### Middleware Flow
- `User` - Requires authenticated user
- `Admin` - Requires admin privileges
- `Guest` - Only for unauthenticated users
- `NodeToken` - Validates node API tokens

### Service Layer
Services in `src/Services/` handle business logic:
- `Subscribe` - Subscription link generation (Clash, SingBox, SIP002, SIP008, etc.)
- `Payment` - Payment gateway orchestration
- `Gateway/` - Payment implementations (Alipay, PayPal, Stripe, Cryptomus, Epay)
- `Mail/` - Email providers (SMTP, SendGrid, Mailgun, SES, etc.)
- `LLM` - AI integration (OpenAI, Anthropic, Google AI, etc.)
- `Cron` - Scheduled task implementations

### Configuration Access
```php
// Environment variables from .config.php
$_ENV['key']

// Database-stored settings
Config::obtain('setting_name')
```

## Coding Standards

- **Code Style**: PSR-12 (PSR-2 minimum required)
- **Type Declarations**: Use `declare(strict_types=1)` and type hints
- **Request Handling**: Use PSR-7 methods like `$request->getParsedBodyParam()` instead of `$request->getParam()`

## Web API (Node Communication)

The `/mod_mu` endpoint group provides the node API:
- `GET /mod_mu/users` - Fetch user list for node
- `POST /mod_mu/users/traffic` - Report user traffic
- `POST /mod_mu/users/aliveip` - Report online IPs
- `GET /mod_mu/nodes/{id}/info` - Node configuration

Nodes authenticate using the `muKey` configured in `.config.php`.
