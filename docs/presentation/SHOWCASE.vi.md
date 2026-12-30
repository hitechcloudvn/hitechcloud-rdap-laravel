<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud RDAP cho Laravel"></p>

# Showcase: HiTechCloud RDAP cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Tra cứu tên miền qua RDAP từ Laravel, không cần khoá.

Tải về: [PowerPoint](hitechcloud-rdap-laravel-vi.pptx) · [PDF](hitechcloud-rdap-laravel-vi.pdf)

## Bớt nối dây, vẫn client đó

| Trước đây | Với dự án này |
| --- | --- |
| PHP phải chạy lệnh WHOIS rồi tách văn bản | Client được inject trả dữ liệu RDAP dạng mảng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:rdap:ping kiểm tra cấu hình và kết nối |

## Gói thêm gì vào Laravel

<img src="images/features-vi.png" alt="Tên miền; Nameserver; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Từ Composer đến lời gọi đầu tiên

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Các gói và tệp liên quan

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/rdap-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/rdap-sdk | Client PHP với 9 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-rdap.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Cài đặt và kiểm tra

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Chạy lệnh ping
3. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/rdap-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-rdap-config

# .env needs nothing: the API is public

php artisan hitechcloud:rdap:ping
php artisan hitechcloud:rdap:endpoints
```

## Cần lưu ý

- **Chỉ tên miền tại HiTechCloud.** Máy chủ chỉ trả lời cho tên miền thuộc phạm vi của mình, không phải mọi TLD
- **60 yêu cầu mỗi phút mỗi IP.** Hãy lưu tạm kết quả khi kiểm tra danh sách tên miền
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-rdap-laravel-vi.pdf)
