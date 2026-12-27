# HiTechCloud Licensing (ELMS) cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud Licensing (ELMS)](https://github.com/hitechcloudvn/hitechcloud-licensing-sdk) (`hitechcloud/licensing-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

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

Service provider và facade `HiTechCloudLicensing` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_LICENSING_URL` | Địa chỉ API (mặc định `https://licensing.hitechcloud.vn/api`) |
| `HITECHCLOUD_LICENSING_KEY` | Khoá API |
| `HITECHCLOUD_LICENSING_SECRET` | Secret ký request |
| `HITECHCLOUD_LICENSING_TIMEOUT`, `HITECHCLOUD_LICENSING_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Licensing\Facades\Licensing;

$result = Licensing::client()->products->listProducts();
```

Lỗi là lớp con của `HiTechCloud\Licensing\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:licensing:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:licensing:endpoints   # liệt kê 20 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
