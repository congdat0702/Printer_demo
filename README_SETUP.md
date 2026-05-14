# Tài Liệu Hướng Dẫn Cài Đặt Dự Án (Setup Guide)

> **Lưu ý quan trọng**: Toàn bộ cấu hình và hướng dẫn dưới đây chỉ chạy độc lập ở môi trường **Local** (trên máy cá nhân) thông qua Docker. Cấu hình này **không kết nối** và **không can thiệp** vào Database hoặc server thực tế (production).

Tài liệu này tổng hợp toàn bộ các cấu hình, công nghệ và các bước để người mới có thể khởi chạy dự án một cách nhanh chóng.

## 1. Stack Công Nghệ & Phiên Bản

**Backend:**
- **PHP**: `8.1`
- **Framework**: Laravel `10.x` (`^10.10`)
- **Web Server**: Apache (tích hợp sẵn trong Docker)

**Frontend:**
- **Node.js**: `20.x`
- **Framework**: Vue.js `3.4.x` kết hợp với Inertia.js
- **Build Tool**: Vite (`5.4.x`)
- **CSS Framework**: TailwindCSS (`3.4.x`)

**Database:**
- **Hệ quản trị CSDL**: MySQL `8.0`

---

## 2. Cấu Hình Hệ Thống (Docker)

Dự án đã được tích hợp sẵn Docker & Docker Compose để dễ dàng khởi chạy môi trường local mà không cần cài đặt PHP/MySQL trực tiếp lên máy.

Các containers sẽ được tạo khi chạy Docker Compose:
- **app (`printer_app`)**: Container chứa mã nguồn Laravel chạy trên PHP 8.1 và Apache. Có mapping ra **Port 8000** ở máy host (`http://localhost:8000`).
- **db (`printer_db`)**: Container chạy MySQL 8.0. Port mapping: **3307**.
- **phpmyadmin (`printer_phpmyadmin`)**: Công cụ quản lý Database trực quan. Có mapping ra **Port 8080** (`http://localhost:8080`).

---

## 3. Thông Tin Database (Mặc định theo Docker)

Nếu chạy qua Docker, thông tin kết nối CSDL mặc định trong `.env` nên thiết lập như sau:
- **DB_CONNECTION**: `mysql`
- **DB_HOST**: `db` (Tên service trong docker-compose)
- **DB_PORT**: `3306` (Port nội bộ của container)
- **DB_DATABASE**: `vo9caihgz8ve_nguyendatdev`
- **DB_USERNAME**: `vo9caihgz8ve_nguyendatdev`
- **DB_PASSWORD**: `vo9caihgz8ve_nguyendatdev`

*(Mật khẩu Root của DB trong Docker là `root_password`)*

---

## 4. 🚀 Lệnh Khởi Chạy Nhanh (Quick Start)

Nếu bạn đã có sẵn Docker trên máy, chỉ cần mở Terminal (hoặc Command Prompt/PowerShell) tại thư mục dự án và copy/paste toàn bộ khối lệnh sau để chạy:

```bash
# 1. Tạo file cấu hình môi trường
cp .env.example .env

# 2. Khởi tạo và chạy các containers Docker ngầm
docker-compose up -d --build

# 3. Đợi vài giây cho container khởi động, sau đó tạo Key bảo mật
docker-compose exec app php artisan key:generate

# 4. Chạy Migration để tạo cấu trúc bảng trong Database
docker-compose exec app php artisan migrate --seed
```
*Ghi chú: Lệnh `cp` dùng cho Linux/Mac hoặc Git Bash. Nếu dùng Command Prompt Windows, hãy dùng `copy .env.example .env`*

---

## 5. Các Bước Cài Đặt Chi Tiết (Dành cho ai muốn hiểu rõ)

Dưới đây là các bước tuần tự để chạy dự án lần đầu tiên:

### Bước 1: Chuẩn bị file biến môi trường `.env`
Copy file `.env.example` thành `.env` và cấu hình lại thông tin Database (nếu chạy Docker, có thể giữ nguyên cấu hình như mục 3).
```bash
cp .env.example .env
```

### Bước 2: Khởi chạy môi trường bằng Docker
Bạn chỉ cần cài sẵn Docker và Docker Compose trên máy, sau đó mở Terminal tại thư mục gốc của dự án và chạy:
```bash
docker-compose up -d --build
```
*Lệnh này sẽ build image (cài đặt các thư viện PHP, Node, và build frontend bằng npm) và chạy các container chạy ngầm.*

### Bước 3: Cài đặt Dependencies nội bộ
Mặc định Dockerfile đã có luồng chạy `composer install` và `npm run build`. Tuy nhiên, nếu bạn muốn dev trực tiếp ngoài máy host, bạn có thể chạy:
```bash
composer install
npm install
npm run dev
```

### Bước 4: Tạo App Key và Chạy Migration
Tiếp tục vào bên trong container `app` để tạo Key bảo mật và khởi tạo bảng vào database (hoặc chạy lệnh thông qua exec):
```bash
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
```

*(Lưu ý: Nếu có sẵn file SQL backup tên `vo9caihgz8ve_nguyendatdev.sql`, bạn có thể bỏ comment ở dòng volume trong file `docker-compose.yml` để DB tự động import khi khởi tạo db).*

---

## 5. Truy Cập Ứng Dụng
Sau khi cài đặt xong, bạn có thể truy cập qua các địa chỉ sau:
- **Ứng dụng chính**: [http://localhost:8000](http://localhost:8000)
- **Quản lý Database (phpMyAdmin)**: [http://localhost:8080](http://localhost:8080)
  - User: `vo9caihgz8ve_nguyendatdev`
  - Pass: `vo9caihgz8ve_nguyendatdev`
