# FoxESS PHP SDK - Agent Notes

## Build & Test

```bash
composer install
vendor/bin/phpunit
```

## Architecture

- `src/FoxEss.php` is the main entry point.
- `src/Auth/OAuth2Provider.php` handles the Authorization Code grant.
- `src/Http/ApiClient.php` attaches signature, timestamp, and Authorization headers to every request.
- Signature: `md5($path . "\r\n" . $token . "\r\n" . $timestamp)`
- All endpoints return typed DTOs or arrays of DTOs.
- Laravel bridge lives in `src/Laravel/` and uses `CacheTokenStorage` by default.

## Code Style

- PHP 8.2+ with `declare(strict_types=1)`
- Typed properties and return types everywhere
- `readonly` classes for DTOs