# Online Store API

## Installation

```bash
composer install
cp .env.example .env
```

Import database:

```bash
mysql -u root -p dummy_online_store < database/schema.sql
```

Run server:

```bash
php -S localhost:8000 -t public
```

## Endpoints

### Create Product

POST /api/products

```json
{
  "name": "iPhone",
  "price": 10000000,
  "stock": 10
}
```

### Create Order

POST /api/orders

```json
{
  "product_id": 1,
  "qty": 1
}
```

## Flash Sale Test

Set stock product = 10

Run:

```bash
php tests/FlashSaleTest.php
```

If Product Stock is 9, then Expected:

```text
Success : 9
Failed : 91
```

Stock never becomes negative because inventory is protected using:

SELECT ... FOR UPDATE

## demo api :

POST https://dummy-online-store.daniode.com/api/products

POST https://dummy-online-store.daniode.com/api/orders
