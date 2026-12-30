<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud RDAP cho Laravel: Tra cứu tên miền qua RDAP từ Laravel, không cần khoá"></p>

# HiTechCloud RDAP cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud RDAP. Gói đăng ký client PHP `hitechcloud/rdap-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12; bản thân API không cần khoá.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-rdap-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-rdap-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Gói thêm gì vào Laravel: Tên miền; Nameserver; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-rdap-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-rdap-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/rdap-laravel)](https://packagist.org/packages/hitechcloud/rdap-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/rdap-sdk`](https://github.com/hitechcloudvn/hitechcloud-rdap-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/rdap-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-rdap.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Rdap\RdapClient;
use HiTechCloud\Laravel\Rdap\Facades\Rdap;

$result = Rdap::client()->system->health();

// hoặc inject client
public function show(RdapClient $client) { return $client->system->health(); }
```

Lỗi là lớp con của `HiTechCloud\Rdap\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `system` | 1 | Tình trạng dịch vụ RDAP |
| `rdap` | 4 | Trợ giúp RDAP; Tra RDAP tên miền do nhà đăng ký này quản lý và các TLD registry HiTechCloud; Tra RDAP nameserver; Tra RDAP entity |
| `legacy` | 4 | Kiểm tra còn trống kiểu cũ; Kiểm tra kiểu cũ trả AVAILABLE/REGISTERED/ERROR; WHOIS dạng văn bản kiểu cũ; WHOIS văn bản lấy từ RDAP |

Mỗi nhóm là một thuộc tính của client, ví dụ `Rdap::client()->system`. `php artisan hitechcloud:rdap:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-rdap-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Rdap\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
