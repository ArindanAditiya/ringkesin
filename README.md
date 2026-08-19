# Ringkesin

Ringkesin is a simple, fast, and responsive URL shortener application built with Laravel 12 and Tailwind CSS. 

## Features

- **URL Shortening:** Easily convert long, cumbersome URLs into short, manageable links.
- **QR Code Generation:** Generate and display QR codes for your shortened links for quick mobile access.
- **Modern UI:** Beautiful and responsive user interface crafted with Tailwind CSS v4.
- **Fast Redirection:** Quick and seamless redirection from the short link to the original destination.

## Tech Stack

- **Backend Framework:** [Laravel 12](https://laravel.com/)
- **Frontend Styling:** [Tailwind CSS v4](https://tailwindcss.com/)
- **Asset Bundling:** [Vite](https://vitejs.dev/)

## Prerequisites

Make sure you have the following installed on your local development machine:
- PHP ^8.2
- Composer
- Node.js and npm (or yarn)

## Installation & Setup

1. **Clone the repository** (or navigate to the project directory):
   ```bash
   cd ringkesin
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install NPM dependencies:**
   ```bash
   npm install
   ```

4. **Environment Configuration:**
   Copy the example environment file and generate the application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Make sure to update your database credentials inside the `.env` file if needed.*

5. **Run Database Migrations:**
   Run the migrations to create the necessary tables in your database:
   ```bash
   php artisan migrate
   ```

6. **Build Frontend Assets:**
   Build the assets for production or start the Vite development server:
   ```bash
   # For production build
   npm run build

   # For development
   npm run dev
   ```

7. **Run the Local Server:**
   Start the Laravel development server:
   ```bash
   php artisan serve
   ```
   The application should now be accessible at `http://localhost:8000`.

## License

This application is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
