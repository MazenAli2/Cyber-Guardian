# 🛡️ Cyber Guardian (سايبر جارديان)

Cyber Guardian is a comprehensive cybersecurity platform designed to raise awareness about digital threats and provide a secure channel for reporting cybercrimes. It empowers users to protect themselves in the digital world through education and community support.

## 🚀 Features

-   **Incident Reporting System**: Securely report cybercrimes like blackmail, phishing, and hacking.
-   **Educational Content**: A public library of articles and tips to enhance cybersecurity awareness.
-   **Public Awareness Hub**: A modern, responsive landing page showcasing the platform's mission and services.
-   **Role-Based Access Control**:
    -   **Admin**: Manage users, reports, and articles via a dedicated dashboard.
    -   **User**: Track report status and access educational resources.
-   **Secure Authentication**: Built with Laravel Breeze for robust login and registration.
-   **RTL Support**: Fully localized interface for Arabic users.
-   **Dark Mode UI**: A premium, eye-friendly dark theme designed with Tailwind CSS.

## 🛠️ Technology Stack

-   **Framework**: [Laravel 10](https://laravel.com)
-   **Frontend**: [Livewire 3](https://livewire.laravel.com)
-   **Styling**: [Tailwind CSS](https://tailwindcss.com)
-   **Interactivity**: [Alpine.js](https://alpinejs.dev)
-   **Database**: MySQL

## ⚙️ Installation

To set up the project locally, follow these steps:

1.  **Clone the repository**
    ```bash
    git clone https://github.com/your-username/cyber-guardian.git
    cd cyber-guardian
    ```

2.  **Install PHP dependencies**
    ```bash
    composer install
    ```

3.  **Install Node.js dependencies**
    ```bash
    npm install
    ```

4.  **Configure Environment**
    Copy the example environment file and configure your database settings:
    ```bash
    cp .env.example .env
    ```
    Update `.env` with your database credentials:
    ```env
    DB_DATABASE=cyber_guardian
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

6.  **Run Migrations & Seed Database**
    This will create the tables and populate them with initial data (including the admin account).
    ```bash
    php artisan migrate --seed
    ```

## 🖥️ Usage

1.  **Start the Development Servers**
    Open two terminals and run:
    ```bash
    # Terminal 1 (Laravel Server)
    php artisan serve
    ```
    ```bash
    # Terminal 2 (Vite Assets)
    npm run dev
    ```

2.  **Access the Application**
    Open your browser and navigate to `http://127.0.0.1:8000`.

## 🔑 Default Credentials

The database seeder creates the following default accounts for testing:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@cyber.com` | `password123` |
| **User** | `user@cyber.com` | `password123` |

> **Note**: For security, please change these credentials or delete these users before deploying to production.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
