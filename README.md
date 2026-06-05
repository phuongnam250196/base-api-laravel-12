# JAC API

JAC API is a specialized backend service built with Laravel 11, designed to provide a robust authentication system and core business logic for the JAC application. It features a modern architecture with a focus on security, scalability, and internationalization.

## Key Features

### 1. Robust Authentication
- **JWT-Based**: Secure stateless authentication using JSON Web Tokens.
- **Full Auth Flow**: Includes Login, Logout, Profile Management (`/me`), Forgot Password, and Reset Password.
- **Email Verification**: Specialized logic for verifying email changes with token validation.

### 2. Localization & Multi-language
The system is pre-configured with extensive support for:
- **Vietnamese (vi_VN)**: Localized address formats, person names, and date-time strings (Carbon).
- **Korean (ko_KR)**: Specialized internet and person providers for regional data accuracy.

### 3. API Documentation
- **OpenAPI 3.0**: Fully documented using PHP Attributes.
- **Swagger UI**: Integrated testing interface to explore and execute API endpoints directly.

### 4. Clean Architecture
- **Controller-Service Pattern**: Business logic is decoupled from controllers into dedicated Service classes (e.g., `AuthService`).
- **Request Validation**: Strict data validation using specialized Form Request classes.
- **Standardized Responses**: Consistent JSON structure for success and error states managed via `ResponseHelper`.

## Tech Stack

- **Framework:** Laravel 11.x
- **PHP:** 8.2+
- **Auth:** JWT-Auth (tymon/jwt-auth)
- **Documentation:** L5-Swagger (OpenAPI 3.0)

## Getting Started

### Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd jac-api
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Environment Configuration:**
   ```bash
   cp .env.example .env
   ```
   Update `.env` with your database credentials and `APP_URL`.

4. **Generate Security Keys:**
   ```bash
   php artisan key:generate
   php artisan jwt:secret
   ```

5. **Database Setup:**
   ```bash
   php artisan migrate
   ```

### Documentation

check lint, run:
```bash
./vendor/bin/phpcs ./app
./vendor/bin/phpcbf
```

To generate or update the Swagger documentation, run:
```bash
php artisan l5-swagger:generate
```

View the interactive API docs at:
`{APP_URL}/api/documentation` (e.g., `http://localhost:8000/api/documentation`)

## Development

### Standard Response Structure
All responses follow this pattern:
- **Success:** `{ "success": true, "data": {...}, "message": "..." }`
- **Error:** `{ "success": false, "message": "...", "errors": [...] }`
