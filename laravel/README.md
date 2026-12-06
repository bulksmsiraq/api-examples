# Laravel (10/11/12)

1. `.env`:
   ```
   BSI_API_KEY=your_api_key_here
   BSI_SENDER_ID=YourApp
   ```
2. Add to `config/services.php`:
   ```php
   'bulksmsiraq' => [
       'key'    => env('BSI_API_KEY'),
       'sender' => env('BSI_SENDER_ID'),
       'url'    => env('BSI_BASE_URL', 'https://gateway.standingtech.com/api/v5'),
   ],
   ```
3. Copy `app/Services/BulkSmsIraq.php` and `app/Http/Controllers/OtpController.php`, then add the routes from `routes.php`.

Full tutorial: https://bulksmsiraq.com/send-sms-otp-php-laravel-iraq/
