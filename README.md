# User Management Dashboard

A Laravel 13 user-management dashboard focused on backend correctness and a
clear Blade interface. It supports CRUD, prefix search, status filtering,
pagination, ban/unban operations, validation, password hashing, and
centralized response messages.

## Requirements

- PHP 8.3 or newer
- Composer
- MySQL for local application use
- PHP extensions `mbstring` and `pdo_mysql`
- `pdo_sqlite` may be enabled to run the test suite with the PHPUnit settings

## Installation

1. Copy the example environment file:

   ```powershell
   Copy-Item .env.example .env
   ```

2. Set the database values in `.env`. Do not submit the real `.env` file.
3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Create the database tables and seed at least 30 users:

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Start the development server:

   ```bash
   php artisan serve
   ```

Open `http://127.0.0.1:8000/users`.

## Main behavior

- Search starts matching as soon as the entered text is typed.
- Search matches the beginning of a user's name or email.
- Selecting 10, 20, or 50 users per page applies immediately.
- Selecting All, Active, or Banned applies immediately.
- Pagination preserves the current search and filter values.
- Passwords are hashed and never displayed.
- Ban and unban are independent backend operations.

## Testing

Run the complete PHPUnit suite:

```bash
php artisan test --compact
```

The feature tests verify creation, hashing, update uniqueness, ban/unban,
query validation, prefix search, pagination inputs, password privacy, and
redirect behavior.

## Documentation

- [ANALYSIS.md](ANALYSIS.md): current requirements, assumptions, and design.
- [RESPONSES.md](RESPONSES.md): response and frontend behavior.
- [FUNCTIONS.md](FUNCTIONS.md): Laravel functions used in the backend.

## Submission rule

Submit `.env.example`, not `.env`. The real `.env` is local-only, ignored by
Git, and may contain database credentials or other environment-specific data.

