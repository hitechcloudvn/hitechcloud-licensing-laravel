<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Licensing cho Laravel"></p>

# Showcase: HiTechCloud Licensing cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Kiểm tra và cấp license cho khách từ ứng dụng Laravel.

Tải về: [PowerPoint](hitechcloud-licensing-laravel-vi.pptx) · [PDF](hitechcloud-licensing-laravel-vi.pdf)

## Một chỗ duy nhất cho client API

| Trước đây | Với dự án này |
| --- | --- |
| License được tạo tay sau khi bán | Listener của đơn đã trả gọi endpoint đối tác có ký |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |

## Có gì sau lệnh composer require

<img src="images/features-vi.png" alt="Kiểm tra và kích hoạt; Khoá lưu tại máy; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Gói nằm ở đâu trong ứng dụng

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Từng phần và nhiệm vụ

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/licensing-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/licensing-sdk | Client PHP với 20 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-licensing.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Đưa vào chạy

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/licensing-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-licensing-config

# .env
HITECHCLOUD_LICENSING_KEY=...
HITECHCLOUD_LICENSING_SECRET=...

php artisan hitechcloud:licensing:ping
php artisan hitechcloud:licensing:endpoints
```

## Giới hạn cần tính trước

- **Thu hồi là không hoàn tác.** Dùng tạm ngưng nếu có thể cần khôi phục license
- **Giới hạn tần suất.** 120 yêu cầu mỗi 60 giây: hãy lưu tạm kết quả, đừng kiểm tra ở mỗi lượt xem trang
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-licensing-laravel-vi.pdf)
