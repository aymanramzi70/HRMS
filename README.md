# 🧑‍💼 HRMS System (Human Resources Management System)

A comprehensive and robust Human Resources Management System built with **Laravel 11**, designed to streamline HR operations, manage employee data, track attendance, handle leave requests, manage documents and assets, and provide insightful reports.

---

## 📚 Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [Installation & Setup](#installation--setup)
- [Usage](#usage)
- [Roles & Permissions](#roles--permissions)
- [Known Issues](#known-issues)
- [Contributing](#contributing)
- [License](#license)
- [Contact](#contact)

---

## 🚀 Features

This HRMS system includes a wide range of functionalities to manage human resources efficiently:

### ✅ Employee Management

- Add, update, delete, and view comprehensive employee profiles.
- Mandatory user account creation upon employee addition.
- Advanced search and filtering for employee records.

### ✅ Department & Designation Management

- Manage organizational departments and job titles dynamically.
- Link employees to their respective departments and designations.

### ✅ Attendance Management

- Record and track employee check-in/check-out times.
- Filter and view attendance records.
- Role-based access: employees see their own, admins/managers see all.

### ✅ Leave Management

- Employees can submit leave requests.
- Admins/Managers can approve or reject requests.
- Automatic adjustment of leave balances.

### ✅ Leave Balance Tracking

- Track annual, sick, and other leave types per year.
- View total, used, and available days.

### ✅ Document Management

- Upload, organize, and manage employee-related documents.
- Support for download, metadata editing, and deletion.

### ✅ Asset Management

- Track company assets (e.g., laptops, phones).
- Manage asset lifecycle and assign to employees.

### ✅ Roles & Permissions (Spatie)

- Role-based access control: Admin, Manager, Employee.
- Admin panel for managing user roles.

### ✅ Multilingual Support

- Switch between Arabic (AR) and English (EN) seamlessly.

### ✅ Dynamic Dashboard

- Personalized dashboards based on user role.

### ✅ Advanced Reporting Module

- Generate reports: Monthly Attendance, Leave Summary, Daily Attendance by Department.
- Export reports to **Excel** and **PDF**.

### ✅ Self-Service Profile Management

- Employees can update their own personal information.

### ✅ Activity Log (Spatie)

- Track and filter user actions in the system.

### ✅ System Settings

- Admins can configure global settings (company name, leave days, etc.).

### ✅ Notification System

- In-app and email notifications for leave status and other events.

---

## 🧰 Technologies Used

- **Backend:** Laravel 11 (PHP 8.2+)
- **Database:** MySQL
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Authentication:** Laravel Breeze
- **Packages:**
  - `spatie/laravel-permission` (Roles & Permissions)
  - `spatie/laravel-activitylog` (Activity Log)
  - `maatwebsite/excel` (Excel Export)
  - `barryvdh/laravel-dompdf` (PDF Export)
- **Package Management:** Composer, npm
- **Version Control:** Git

---

## 🛠 Installation & Setup

### 📋 Prerequisites

Ensure your system includes:

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL (or PostgreSQL/SQLite)
- Web server (Apache/Nginx or Laravel’s built-in server)
- Required PHP extensions: `pdo`, `mbstring`, `gd`, `zip`, `fileinfo`

### 🧪 Installation Steps

1. **Clone the Repository:**
    ```bash
    git clone https://github.com/aymanramzi70/HRMS.git
    cd HRMS
    ```

2. **Install Composer Dependencies:**
    ```bash
    composer install
    ```

3. **Install Node.js Dependencies:**
    ```bash
    npm install
    ```

4. **Configure `.env` File:**
    ```bash
    cp .env.example .env
    ```

    Edit your `.env` file with DB and mail settings:

    ```dotenv
    APP_NAME="HRMS System"
    APP_URL=http://localhost:8000

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=hrms_db
    DB_USERNAME=root
    DB_PASSWORD=

    MAIL_MAILER=smtp
    MAIL_HOST=smtp.mailtrap.io
    MAIL_PORT=2525
    MAIL_USERNAME=your_mailtrap_username
    MAIL_PASSWORD=your_mailtrap_password
    MAIL_ENCRYPTION=tls
    MAIL_FROM_ADDRESS="no-reply@hrms.com"
    MAIL_FROM_NAME="${APP_NAME}"
    ```

5. **Generate Application Key:**
    ```bash
    php artisan key:generate
    ```

6. **Run Migrations and Seeders:**
    > ⚠️ Warning: This will wipe your DB.
    ```bash
    php artisan migrate:fresh --seed
    ```

7. **Create Storage Symlink:**
    ```bash
    php artisan storage:link
    ```

8. **Install Fonts for Arabic PDF:**

    - Download **Amiri** font from [Google Fonts](https://fonts.google.com/specimen/Amiri)
    - Run:
      ```bash
      php artisan dompdf:install-font "Amiri" "/path/Amiri-Regular.ttf" "/path/Amiri-Bold.ttf"
      ```

    - Ensure in `config/dompdf.php`:
      ```php
      'default_font' => 'Amiri',
      'unicode_enabled' => true,
      'enable_remote' => true,
      ```

9. **Clear Caches:**
    ```bash
    php artisan optimize:clear
    php artisan permission:cache-clear
    composer dump-autoload
    ```

10. **Start the App:**

    - Laravel server:
      ```bash
      php artisan serve
      ```

    - Frontend dev server (new terminal):
      ```bash
      npm run dev
      ```

    - Queue worker (new terminal):
      ```bash
      php artisan queue:listen
      ```

---

## 👨‍💼 Usage

- Access via `http://localhost:8000`
- **Default Admin Login:**
  - Email: `admin@example.com`
  - Password: `password`

Explore features based on your assigned role.

---

## 🔐 Roles & Permissions

| Role    | Access Level |
|---------|--------------|
| Admin   | Full access to all modules |
| Manager | Access to HR modules and reports |
| Employee| Limited to personal info, documents, and requests |

Permissions are powered by `spatie/laravel-permission`.

---

## 🐞 Known Issues

- **Arabic PDF Issues:** Use Amiri font and proper DomPDF configuration. Some Arabic rendering issues may occur depending on the server.

---

## 🤝 Contributing

We welcome all contributions!

- Fork the repo
- Create a new branch
- Submit your pull request

Or feel free to open an issue for bug reports or feature suggestions.

---

## 📄 License

This project is open-source and licensed under the [MIT License](https://opensource.org/licenses/MIT).

---

## 📬 Contact

**Ayman Ramzi Alzubairi**  
📧 Email: [aymanramzi70@gmail.com](mailto:aymanramzi70@gmail.com)  
🔗 GitHub: [aymanramzi70](https://github.com/aymanramzi70)

---

*Thank you for using HRMS!*
