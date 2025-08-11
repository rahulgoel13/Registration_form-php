# Laravel Registration Form

A simple Laravel application that provides only a user registration form.

## Features

- User registration with the following fields:
  - Name (required)
  - Email (required, unique)
  - Phone (optional)
  - Address (required)
  - Password (required, minimum 8 characters)
  - Password confirmation (required)

## Installation

1. Clone the repository
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and configure your database
4. Run migrations: `php artisan migrate`
5. Start the server: `php artisan serve`

## Usage

1. Navigate to `http://127.0.0.1:8000` or `http://127.0.0.1:8000/register`
2. Fill out the registration form
3. Submit to create a new user
4. Success message will be displayed after registration

## Database

The application uses PostgreSQL by default. Make sure to:
1. Create a database named `laravel_registration`
2. Update the `.env` file with your database credentials
3. Run `php artisan migrate` to create the tables

## Requirements

- PHP 8.1+
- Laravel 11+
- PostgreSQL (or any other database supported by Laravel)
- PHP extensions: intl, pdo, pdo_pgsql, etc.
