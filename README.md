# 📚 HỆ THỐNG ĐĂNG KÝ MÔN HỌC

## 📋 Giới thiệu
Dự án **Đăng ký môn học** được xây dựng bằng **Laravel Framework** theo mô hình **MVC** (Model - View - Controller).  
Hệ thống hỗ trợ quản lý sinh viên, môn học và thực hiện đăng ký môn học với các quy tắc kinh doanh rõ ràng:

- Không cho phép đăng ký trùng môn
- Giới hạn tối đa **18 tín chỉ** mỗi sinh viên
- Validation dữ liệu đầy đủ
- Giao diện thân thiện với **Bootstrap 5**

Đây là **Bài 3** thuộc bài tập thực hành Chương 2 môn Laravel.

## ✨ Các chức năng chính
- Quản lý Sinh viên (Thêm, hiển thị danh sách, phân trang)
- Quản lý Môn học (Thêm, hiển thị danh sách, số tín chỉ)
- Đăng ký môn học cho sinh viên
- Hiển thị danh sách đăng ký kèm tổng số tín chỉ của từng sinh viên
- Hủy đăng ký môn học
- Kiểm tra và thông báo lỗi khi:
  - Đăng ký trùng môn
  - Vượt quá giới hạn 18 tín chỉ

## 🛠 Công nghệ sử dụng
- **Laravel 11**
- **PHP 8.2+**
- **MySQL** (MariaDB)
- **Eloquent ORM** & Migration
- **Blade Template Engine**
- **Bootstrap 5**
- **Validation** của Laravel

## 📂 Thiết kế Cơ sở dữ liệu
- **students**: `id`, `name`, `email`, `created_at`, `updated_at`
- **courses**: `id`, `name`, `credits`, `created_at`, `updated_at`
- **enrollments**: `id`, `student_id`, `course_id`, `created_at`, `updated_at` (unique: student_id + course_id)

## 🚀 Hướng dẫn cài đặt và chạy

### 1. Cài đặt dependencies
```bash
composer install