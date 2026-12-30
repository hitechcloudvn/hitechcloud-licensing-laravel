<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Licensing cho Laravel: Kiểm tra và cấp license cho khách từ ứng dụng Laravel"></p>

# HiTechCloud Licensing cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Licensing. Gói đăng ký client PHP `hitechcloud/licensing-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-licensing-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-licensing-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Có gì sau lệnh composer require: Kiểm tra và kích hoạt; Khoá lưu tại máy; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-licensing-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-licensing-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/licensing-laravel)](https://packagist.org/packages/hitechcloud/licensing-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/licensing-sdk`](https://github.com/hitechcloudvn/hitechcloud-licensing-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/licensing-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-licensing.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Licensing\LicensingClient;
use HiTechCloud\Laravel\Licensing\Facades\Licensing;

$result = Licensing::client()->products->listProducts();

// hoặc inject client
public function show(LicensingClient $client) { return $client->products->listProducts(); }
```

Lỗi là lớp con của `HiTechCloud\Licensing\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `license` | 5 | Kiểm tra bản quyền; Đăng ký kích hoạt cho tên miền; Gỡ kích hoạt theo tên miền; Kiểm tra local key đã cấp |
| `updates` | 1 | Phiên bản mới nhất của sản phẩm |
| `products` | 2 | Sản phẩm đang bán; version.json của phiên bản mới nhất |
| `partner` | 8 | Tạo license; Gia hạn license; Đặt lại kích hoạt của license; Cấp lại license |
| `contract` | 3 | Sinh license từ contract key; Xoá license thuộc contract; Hạn mức và quyền của contract |
| `downloads` | 1 | Lấy bản tải của phiên bản |

Mỗi nhóm là một thuộc tính của client, ví dụ `Licensing::client()->license`. `php artisan hitechcloud:licensing:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-licensing-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Licensing\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
