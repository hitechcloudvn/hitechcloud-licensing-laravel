<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Licensing for Laravel"></p>

# HiTechCloud Licensing for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Verify licences and issue them to customers from a Laravel application.

Download: [PowerPoint](hitechcloud-licensing-laravel-en.pptx) · [PDF](hitechcloud-licensing-laravel-en.pdf)

## One place for the API client

| Before | With this project |
| --- | --- |
| Licences are created by hand after a sale | A listener on the paid order calls the signed partner endpoint |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |

## What you get after composer require

<img src="images/features-en.png" alt="Verify and activate; Local key; Client from the container; One config file; Typed exceptions; Artisan commands">

## How the package fits in

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## The pieces and their jobs

| Part | What it does |
| --- | --- |
| hitechcloud/licensing-laravel | This package: provider, facade, config file and commands |
| hitechcloud/licensing-sdk | PHP client with 20 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-licensing.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Get it running

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/licensing-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-licensing-config

# .env
HITECHCLOUD_LICENSING_KEY=...
HITECHCLOUD_LICENSING_SECRET=...

php artisan hitechcloud:licensing:ping
php artisan hitechcloud:licensing:endpoints
```

## Limits to plan for

- **Revoking cannot be undone.** Use suspend when you may want to bring the licence back
- **Rate limit.** 120 requests per 60 seconds: cache the result, do not verify on every page view
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-licensing-laravel-en.pdf)
