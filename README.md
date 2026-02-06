# Product Manager

A product management dashboard built with Symfony 8 and MySQL.

## Requirements

- PHP >= 8.4
- MySQL 8.0
- Composer

## Setup

```bash
composer install
```

Configure the database connection in `.env`:

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/product_manager?serverVersion=8.0&charset=utf8mb4"
```

Create the database and run migrations:

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Start the server:

```bash
symfony server:start
```

## Routes

| Route | Method | Description |
|---|---|---|
| `/` | GET | Product dashboard |
| `/api/product/` | GET | List all products |
| `/api/product/{id}` | GET | Get a product |
| `/api/product/` | POST | Create a product |
| `/api/product/{id}` | PUT | Update a product |
| `/api/product/{id}` | DELETE | Delete a product |

API documentation available at `/api/doc`.
