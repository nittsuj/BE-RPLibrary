# RPLibrary Backend API Documentation

RPLibrary is a library management system built for the Oprec Admin Lab RPL 2026. This API allows users to browse and borrow books, while providing admins with a suite of management tools to maintain the catalog safely and securely.

## Features Delivered

- **Authentication**: Secure token-based auth with Laravel Sanctum (Login, Register, Logout, Profile Picture updates).
- **Role-Based Access Control**: Middleware protection (`User` and `Admin` separation).
- **Book Management**: Full CRUD interface for administrators, including cover image uploads.
- **Borrowing Pipeline**: Advanced borrowing system preventing out-of-stock borrowing and duplicate active borrowings. The stock statically and dynamically updates upon borrowing and admin return confirmation.
- **Tagging System**: Manage book categorizations dynamically.
- **Automatic Live API Documentation**: Swagger-like live OpenAPI documentation powered by dedoc/scramble.

## Quick Start
1. Setup your `.env` to connect to PostgreSQL.
2. Link the storage for image uploads:
   ```bash
   php artisan storage:link
   ```
3. Run migrations and seed the initial admin/user data:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. Start the server:
   ```bash
   php artisan serve
   ```

### Default Credentials (from Seeder)
- **Admin**: `admin@rplibrary.com` / `password`
- **User**: `user@rplibrary.com` / `password`

## Interactive API Docs
Thanks to `dedoc/scramble`, you can view the fully interactive OpenAPI Specification for all the implemented endpoints.
Simply head to your local server at:
**[http://localhost:8000/docs/api](http://localhost:8000/docs/api)**
