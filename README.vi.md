# HiTechCloud RDAP cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud RDAP](https://github.com/hitechcloudvn/hitechcloud-rdap-sdk) (`hitechcloud/rdap-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-rdap-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-rdap-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/rdap-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-rdap-config
```

Service provider và facade `HiTechCloudRdap` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_RDAP_URL` | Địa chỉ API (mặc định `https://rdap.hitechcloud.vn`) |
| `HITECHCLOUD_RDAP_TIMEOUT`, `HITECHCLOUD_RDAP_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Rdap\Facades\Rdap;

$result = Rdap::client()->system->health();
```

Lỗi là lớp con của `HiTechCloud\Rdap\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:rdap:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:rdap:endpoints   # liệt kê 9 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
