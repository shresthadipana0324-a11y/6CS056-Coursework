# SkinShelf

## Project Overview

SkinShelf is a skincare product and personal routine management system proposed for the 6CS056 Advanced Full-Stack Development coursework.

## Technologies

- Laravel
- PHP
- MySQL
- Blade
- JavaScript
- Open Beauty Facts API

## Local Development Setup

### Requirements

- PHP 8.3 or higher
- Composer
- MySQL
- Node.js and npm
- Git

### Installation

1. Clone the repository.
2. Run `composer install`.
3. Run `cp .env.example .env` for a fresh installation.
4. Run `php artisan key:generate`.
5. Create the MySQL database and a dedicated database user.
6. Configure database credentials in the `.env` file.
7. Run `php artisan migrate`.
8. Run `npm install` and `npm run build`.
9. Run `php artisan serve`.

## Version Control

- main: Stable application code.
- develop: Active development and feature implementation.

Sensitive environment credentials are excluded from version control.