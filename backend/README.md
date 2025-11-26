# POS Laravel Backend

## Setup

1. Install dependencies: `composer install`
2. Copy `.env.example` to `.env` and configure database
3. Run migrations: `php artisan migrate`
4. Seed data: `php artisan db:seed`
5. Run server: `php artisan serve`

## Default Login

- PIN: 12345 (for both admin and cashier users)
- Email: admin@pos.com or cashier@pos.com
- Password: password

## API Endpoints

- POST /api/login - Login with PIN
- GET /api/products - List products
- POST /api/products - Create product
- PUT /api/products/{id} - Update product
- DELETE /api/products/{id} - Deactivate product
- GET /api/products/search/{query} - Search products
- POST /api/transactions - Create transaction
- GET /api/transactions/held - Get held transactions
- POST /api/transactions/{id}/recall - Recall transaction
- GET /api/reports/sales - Sales report
- GET /api/recommendations/{productId} - Get recommendations

## Features

- Authentication with Sanctum
- Product management
- Transaction processing with hold/recall
- Inventory tracking
- Sales reports
- AI product recommendations