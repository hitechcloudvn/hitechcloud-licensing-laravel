# HiTechCloud Licensing (ELMS) for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Licensing (ELMS) PHP SDK](https://github.com/hitechcloudvn/hitechcloud-licensing-sdk) (`hitechcloud/licensing-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-licensing-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-licensing-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/licensing-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-licensing-config
```

The service provider and the `HiTechCloudLicensing` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_LICENSING_URL` | API base URL (default `https://licensing.hitechcloud.vn/api`) |
| `HITECHCLOUD_LICENSING_KEY` | API key |
| `HITECHCLOUD_LICENSING_SECRET` | API secret (request signing) |
| `HITECHCLOUD_LICENSING_TIMEOUT`, `HITECHCLOUD_LICENSING_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\Licensing\LicensingClient;
use HiTechCloud\Laravel\Licensing\Facades\Licensing;

$result = Licensing::client()->products->listProducts();

// or inject the client
public function show(LicensingClient $client) { return $client->products->listProducts(); }
```

Errors are `HiTechCloud\Licensing\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Artisan

```bash
php artisan hitechcloud:licensing:ping        # check configuration and connectivity
php artisan hitechcloud:licensing:endpoints   # list the 20 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Licensing\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).
