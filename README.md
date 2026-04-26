# Mini Clinic Appointment Registration App

##  Giới thiệu
Ứng dụng đặt lịch khám bệnh trực tuyến cho phòng khám đa khoa. Xây dựng theo yêu cầu Lab Week 2 về HTTP Methods (GET, POST, HEAD, OPTIONS).

##  Công nghệ sử dụng
- PHP 8.x
- Composer (PSR-4 Autoload)
- vlucas/phpdotenv (quản lý biến môi trường)
- Git & GitHub

##  Cài đặt và chạy ứng dụng

### Yêu cầu
- PHP >= 8.0
- Composer
- Git

### Các bước cài đặt

```bash
# 1. Clone repository
git clone https://github.com/icyyth/mini-clinic-appointment.git
cd mini-clinic-appointment

# 2. Cài đặt dependencies
composer install

# 3. Copy .env.example thành .env
copy .env.example .env  # Windows
# hoặc
cp .env.example .env    # Linux/Mac

# 4. Chạy server
php -S localhost:8000 -t public