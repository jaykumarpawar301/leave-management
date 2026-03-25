# Employee Leave Management System (Laravel 12)

# Project Overview
This project is a basic Employee Leave Management System built using Laravel.  
It allows employees to apply for leave and admins to manage (approve/reject) those requests.

---

## Features

### Authentication
- Login system using Laravel Auth
- Password hashing
- Role-based access (Admin / Employee)

### Employee Module
- Apply for leave (AJAX)
- View own leave history
- Leave status tracking (Pending / Approved / Rejected)

### Admin Module
- View all leave requests
- Approve / Reject leave
- Add admin remarks

---

## Database Structure

### Users Table
- id
- name
- email
- password
- role (admin / employee)
- status (active / inactive)

### Leaves Table
- id
- leave_no
- user_id
- leave_type (casual, sick, paid)
- start_date
- end_date
- reason
- status (pending, approved, rejected)
- admin_remark

Step 1:composer create-project laravel/laravel leave-management

Step 2:Configure database in .env
DB_DATABASE=leave_db2
DB_USERNAME=root
DB_PASSWORD=

Step 3:Generate key
php artisan key:generate

Step 4:Run migrations & seeders

Step 5:php artisan migrate:fresh --seed

Step 6:Start server

php artisan serve