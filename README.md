# Hướng dẫn Cài đặt & Chạy dự án (Pull từ GitHub)

Dự án này sử dụng **Laravel** kết hợp với **Vue.js/Inertia**. Dưới đây là các bước để tải code về máy và chạy thành công.

## 1. Tải code về máy (Clone)
Mở Terminal / Command Prompt tại thư mục bạn muốn lưu dự án và chạy lệnh:
```bash
git clone https://github.com/congdat0702/Printer_demo.git
```

Di chuyển vào thư mục dự án:
```bash
cd Printer_demo
```

## 2. Cài đặt các thư viện (Dependencies)
Cài đặt thư viện PHP (yêu cầu máy có sẵn [Composer](https://getcomposer.org/)):
```bash
composer install
```

Cài đặt thư viện Node.js (yêu cầu máy có sẵn [Node.js](https://nodejs.org/)):
```bash
npm install
```

## 3. Cấu hình Môi trường (.env)
Tạo file `.env` từ file mẫu:
- **Trên Windows (CMD/PowerShell):** `copy .env.example .env`
- **Trên Mac/Linux:** `cp .env.example .env`

Sau đó, sinh khóa bảo mật cho ứng dụng:
```bash
php artisan key:generate
```

## 4. Cấu hình Cơ sở dữ liệu (Database)
- Bạn cần tạo một Database trống trong MySQL (ví dụ: `printer_demo`).
- Cập nhật thông tin kết nối DB trong file `.env` vừa tạo:
  ```env
  DB_CONNECTION=mysql
  DB_HOST=127.0.1.1
  DB_PORT=3306
  DB_DATABASE=printer_demo
  DB_USERNAME=root
  DB_PASSWORD=
  ```
- **Lưu ý quan trọng:** File cơ sở dữ liệu `*.sql` không được đẩy lên Git. Hãy **xin trực tiếp file SQL** từ quản lý dự án (hoặc chạy lệnh `php artisan migrate` nếu muốn khởi tạo DB trống).

## 5. Khởi chạy dự án
Bạn cần chạy song song 2 lệnh này (mở 2 tab Terminal khác nhau):

**Tab 1:** Khởi chạy server PHP:
```bash
php artisan serve
```

**Tab 2:** Biên dịch giao diện Vue.js:
```bash
npm run dev
```

Sau khi chạy xong, mở trình duyệt và truy cập vào: [http://localhost:8000](http://localhost:8000)
