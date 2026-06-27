```bash
git clone <url-repositori-anda>
cd wms-shopee-api

composer install

cp .env.example .env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wms_shopee_db
DB_USERNAME=root
DB_PASSWORD=your_password

php artisan key:generate

php artisan migrate

php artisan db:seed --class=ProductSeeder

php artisan serve


URL: http://127.0.0.1:8000/api/webhooks/shopee/orders

Method: GET

Headers:

Accept: application/json

Contoh Respons (200 OK):

JSON
{
  "status": "success",
  "message": "Endpoint Webhook aktif. Silakan gunakan method POST untuk mengirim data pesanan."
}


URL: http://127.0.0.1:8000/api/webhooks/shopee/orders

Method: POST

Headers:

Accept: application/json

Content-Type: application/json

Payload Body (JSON):

JSON
{
  "order_sn": "SHP-2026-998877",
  "warehouse_id": 1,
  "items": [
    {
      "marketplace_sku": "FIT05",
      "quantity": 2
    }
  ]
}
```
