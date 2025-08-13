# HRMS System (Human Resources Management System)

A comprehensive and robust Human Resources Management System built with Laravel 11, designed to streamline HR operations, manage employee data, track attendance, handle leave requests, manage documents and assets, and provide insightful reports.

## Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [Installation & Setup](#installation--setup)
- [Usage](#usage)
- [Roles & Permissions](#roles--permissions)
- [Known Issues](#known-issues)
- [Contributing](#contributing)
- [License](#license)
- [Contact](#contact)

## Features

This HRMS system comes packed with a wide range of functionalities to manage human resources efficiently:

-   **Employee Management:**
    -   Add, update, delete, and view comprehensive employee profiles.
    -   Mandatory user account creation upon employee addition for system login.
    -   Advanced search and filtering for employee records.
-   **Department & Designation Management:**
    -   Dynamically manage organizational departments and job titles (designations).
    -   Seamlessly link employees to their respective departments and designations.
-   **Attendance Management:**
    -   Record and track employee check-in/check-out times.
    -   Filter and view attendance records.
    -   Role-based access control for attendance viewing (employees see their own, managers/admins see all).
-   **Leave Management:**
    -   Employees can submit leave requests.
    -   Admins/Managers can review, approve, or reject leave requests.
    -   Automatic deduction/restoration of leave days from employee balances upon approval/cancellation.
-   **Leave Balance Management:**
    -   Track annual, sick, and other leave balances for each employee per year.
    -   View and manage total, used, and available leave days.
-   **Document Management:**
    -   Securely upload, store, organize, and manage employee-related documents (contracts, certificates, IDs).
    -   Download, edit metadata, and delete documents with proper permissions.
-   **Asset Management:**
    -   Track company assets assigned to employees (laptops, phones, vehicles).
    -   Manage asset status (available, assigned, maintenance, damaged, retired).
    -   Link assets to specific employees.
-   **Role & Permission System (Spatie):**
    -   Granular access control based on user roles (Admin, Manager, Employee).
    -   UI for Admin to manage users and assign single roles.
-   **Multilingual Support:**
    -   Seamless switching between Arabic (AR) and English (EN) interfaces.
-   **Dynamic Dashboard:**
    -   Provides a personalized overview with key statistics and quick links tailored to each user's role.
-   **Advanced Reporting Module:**
    -   Generate detailed reports including Monthly Attendance, Leave Summary, and Daily Attendance by Department.
    -   Export reports to **Excel** and **PDF** formats.
-   **Self-Service Profile Management:**
    -   Employees can update their own basic contact and personal information.
-   **Activity Log (Audit Trail - Spatie):**
    -   Comprehensive logging of all significant user actions and system events for transparency and accountability.
    -   View activity logs with filtering capabilities.
-   **General Settings:**
    -   Admin interface to configure global system settings like company name and default leave days.
-   **Notification System:**
    -   In-app and email notifications for important events (e.g., new leave request, leave status updates).

## Technologies Used

-   **Backend Framework:** Laravel 11 (PHP)
-   **Database:** MySQL (Configurable)
-   **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Vite
-   **Authentication:** Laravel Breeze
-   **Roles & Permissions:** Spatie/Laravel-Permission
-   **Activity Logging:** Spatie/Laravel-Activitylog
-   **Excel Export:** Maatwebsite/Excel
-   **PDF Generation:** Barryvdh/Laravel-DomPDF
-   **Package Management:** Composer (PHP), npm (Node.js)
-   **Version Control:** Git

## Installation & Setup

To get the HRMS System up and running on your local machine, follow these steps:

### Prerequisites

Ensure you have the following installed on your system:

-   **PHP:** >= 8.2
-   **Composer:** Latest version
-   **Node.js & npm:** Latest LTS version
-   **Database Server:** MySQL (recommended) or PostgreSQL, SQLite
-   **Web Server:** Nginx or Apache (Laravel's built-in development server is sufficient for local development)
-   **PHP Extensions:** `pdo`, `mbstring`, `gd`, `zip`, `fileinfo` (ensure `gd` is enabled in `php.ini` for PDF generation).

### Installation Steps

1.  **Clone the Repository:**
    ```bash
    git clone [https://github.com/aymanramzi70/HRMS.git] (https://github.com/aymanramzi70/HRMS.git)
    cd hrms-project
    ```


2.  **Install Composer Dependencies:**
    ```bash
    composer install
    ```

3.  **Install Node.js Dependencies:**
    ```bash
    npm install
    ```

4.  **Configure `.env` File:**
    -   Copy the example environment file:
        ```bash
        cp .env.example .env
        ```
    -   Open `.env` and update your database credentials, `APP_URL`, and mail settings:
        ```dotenv
        APP_NAME="HRMS System"
        APP_URL=http://localhost:8000 # Or your local URL

        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=hrms_db # Your database name
        DB_USERNAME=root     # Your database username
        DB_PASSWORD=         # Your database password

        # Mail Settings (Example with Mailtrap for testing)
        MAIL_MAILER=smtp
        MAIL_HOST=smtp.mailtrap.io
        MAIL_PORT=2525
        MAIL_USERNAME=your_mailtrap_username
        MAIL_PASSWORD=your_mailtrap_password
        MAIL_ENCRYPTION=tls
        MAIL_FROM_ADDRESS="no-reply@hrms.com"
        MAIL_FROM_NAME="${APP_NAME}"
        ```

5.  **Generate Application Key:**
    ```bash
    php artisan key:generate
    ```

6.  **Run Database Migrations and Seeders:**
    This command will create all necessary tables and populate them with initial data (roles, permissions, departments, designations, default admin user).
    **Warning:** This will delete all existing data in your database. Use with caution in development environments.
    ```bash
    php artisan migrate:fresh --seed
    ```
    *(If you only want to run migrations without seeding, use `php artisan migrate`.)*

7.  **Create Storage Symlink:**
    This links the public storage directory for uploaded files.
    ```bash
    php artisan storage:link
    ```

8.  **Install Custom Fonts for PDF (Crucial for Arabic PDF Export):**
    -   Download **Amiri** font files (`.ttf`) from [Google Fonts - Amiri](https://fonts.google.com/specimen/Amiri). Extract them.
    -   Run the following Artisan command, replacing the paths with your actual `.ttf` file paths:
        ```bash
        php artisan dompdf:install-font "Amiri" "C:\path\to\Amiri-Regular.ttf" "C:\path\to\Amiri-Bold.ttf"
        ```
    -   Ensure `config/dompdf.php` has `'default_font' => 'Amiri'`, `'unicode_enabled' => true`, and `'enable_remote' => true`.

9.  **Clear Caches:**
    ```bash
    php artisan optimize:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    php artisan cache:clear
    php artisan permission:cache-clear # For Spatie permissions
    composer dump-autoload
    ```

10. **Start Development Servers:**
    -   Start the Laravel development server:
        ```bash
        php artisan serve
        ```
    -   In a **new terminal window**, start the Vite frontend assets compiler:
        ```bash
        npm run dev
        ```
    -   In a **third terminal window**, start the Queue Worker (for notifications, etc.):
        ```bash
        php artisan queue:listen
        ```
    Keep `npm run dev` and `php artisan queue:listen` running in the background during development.

## Usage

Access the application in your browser at `http://localhost:8000` (or your configured `APP_URL`).

-   **Login:** Use the default admin user created by the seeder (e.g., `admin@example.com` with password `password`).
-   **Dashboard:** Explore the role-specific dashboards.
-   **Navigation:** Use the sidebar to navigate through modules.

## Roles & Permissions

The system defines three primary roles:

-   **Admin:** Full control over all system features, including user and settings management.
-   **Manager:** Manages employees, attendance, leaves, documents, assets, and views reports.
-   **Employee:** Self-service access to own profile, leaves, attendance, documents, and assigned assets.

Permissions are managed via `spatie/laravel-permission`.

## Known Issues

-   **Arabic Text Rendering in PDF Exports:** While a fix involving the "Amiri" font and `dompdf:install-font` has been implemented, occasional issues with complex Arabic text shaping or specific character rendering might still occur depending on the server environment. Ensure all `dompdf` configurations are correct and font files are properly installed.

## Contributing

Contributions are welcome! If you find any bugs or have suggestions for improvements, please feel free to open an issue or submit a pull request on the GitHub repository.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Contact

For any inquiries or feedback, please contact:

-   ** Aiman Ramzi Alzubairi **  
-   aymanramzi70@gmail.com

---
