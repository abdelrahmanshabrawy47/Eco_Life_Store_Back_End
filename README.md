# Eco Life Store Backend

Eco Life Store is a Laravel API and Blade admin dashboard for an eco-focused retail store.

## Requirements

- PHP 8.4.1 or newer
- Composer
- MySQL
- Laravel 13
- Sanctum

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure MySQL in `.env`, then run:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

The application will normally be available at `http://localhost:8000`.

## Database Configuration

Set `DB_CONNECTION=mysql` and provide placeholder-free local values for:

- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

Run migrations after the database is created:

```bash
php artisan migrate
```

## Image Storage

Product images are stored under `storage/app/public/products`. Create the public link with:

```bash
php artisan storage:link
```

Product API responses return an absolute public image URL in the `image` field. Relative paths remain stored in the database. The Blade admin dashboard continues to use Laravel's `Storage::url()` convention.

## Sanctum API Authentication

Register or log in through the public auth endpoints. The login response contains a plain-text Sanctum token. Send it in protected requests:

```http
Authorization: Bearer YOUR_TOKEN
```

Do not expose or commit generated tokens.

## API Endpoints

### Public

| Method | Endpoint | Access | Description |
|---|---|---|---|
| POST | `/api/register` | PUBLIC | Register a customer |
| POST | `/api/login` | PUBLIC | Receive a Sanctum token |
| GET | `/api/products` | PUBLIC | List products |
| GET | `/api/products/{product}` | PUBLIC | Show a product |
| GET | `/api/categories` | PUBLIC | List categories |
| GET | `/api/categories/{category}` | PUBLIC | Show a category |

### Authenticated Customer API

| Method | Endpoint | Access | Description |
|---|---|---|---|
| GET | `/api/user` | AUTH | Current user |
| POST | `/api/logout` | AUTH | Revoke the current token |
| GET/POST | `/api/cart-items` | AUTH | Owned cart items |
| GET/PUT/PATCH/DELETE | `/api/cart-items/{id}` | AUTH | Manage owned cart item |
| GET/POST | `/api/addresses` | AUTH | Owned addresses |
| GET/PUT/PATCH/DELETE | `/api/addresses/{id}` | AUTH | Manage owned address |
| GET/POST | `/api/orders` | AUTH | Owned orders or checkout |
| GET/PUT/PATCH/DELETE | `/api/orders/{id}` | AUTH | Manage owned order |
| GET/POST | `/api/order-items` | AUTH | Owned order items |
| GET/PUT/PATCH/DELETE | `/api/order-items/{id}` | AUTH | Manage owned order item |

Checkout uses `POST /api/orders` with `address_id` and optionally `payment_method`. Prices, totals, shipping, and ownership are calculated server-side.

## Admin Dashboard

The dashboard uses Laravel Blade and normal web-session authentication, not Sanctum.

Open:

```text
/admin/login
```

Use an account whose `is_admin` value is true. Protected dashboard routes:

| Method | Endpoint | Access | Description |
|---|---|---|---|
| GET | `/admin` | ADMIN | Dashboard |
| Resource routes | `/admin/products` | ADMIN | Product management |
| Resource routes | `/admin/categories` | ADMIN | Category management |
| GET/PATCH | `/admin/orders` and `/admin/orders/{id}/status` | ADMIN | Order management |
| GET | `/admin/users` | ADMIN | Read-only user list |
| POST | `/admin/logout` | ADMIN | End dashboard session |

## Testing

```bash
php artisan test
```

The test suite uses PHPUnit's in-memory SQLite configuration.

## Known Limitations

- Shipping is currently calculated as `$0.00`.
- The dashboard and API use separate authentication mechanisms.
- Admin user creation and user editing/deletion are not implemented.
