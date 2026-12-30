<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Licensing for Laravel: Verify licences and issue them to customers from a Laravel application"></p>

# HiTechCloud Licensing for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Licensing. It registers the PHP client `hitechcloud/licensing-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-licensing-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-licensing-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What you get after composer require: Verify and activate; Local key; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-licensing-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-licensing-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/licensing-laravel)](https://packagist.org/packages/hitechcloud/licensing-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/licensing-sdk`](https://github.com/hitechcloudvn/hitechcloud-licensing-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/licensing-laravel) and is discovered automatically by Laravel:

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

Other keys in `config/hitechcloud-licensing.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Licensing\LicensingClient;
use HiTechCloud\Laravel\Licensing\Facades\Licensing;

$result = Licensing::client()->products->listProducts();

// or inject the client
public function show(LicensingClient $client) { return $client->products->listProducts(); }
```

Errors are `HiTechCloud\Licensing\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `license` | 5 | Verify a license; Register an activation for a domain; Remove the activation of a domain; Check a previously issued local key offline-style |
| `updates` | 1 | Latest published version of a product |
| `products` | 2 | Active products; version.json of the latest published version |
| `partner` | 8 | Create a license; Renew a license; Reset activations/bindings of a license; Reissue a license |
| `contract` | 3 | Generate a license from a contract key; Delete a license generated under a contract; Contract quota and permissions |
| `downloads` | 1 | Get a download for a product version |

Each group is a property of the client, for example `Licensing::client()->license`. `php artisan hitechcloud:licensing:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-licensing-sdk#readme).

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

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
