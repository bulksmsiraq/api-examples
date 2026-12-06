<?php
// routes/web.php (uses the session; send the CSRF token from your form or SPA)
use App\Http\Controllers\OtpController;
use Illuminate\Support\Facades\Route;

Route::post('/otp/send', [OtpController::class, 'send'])->middleware('throttle:5,1');
Route::post('/otp/verify', [OtpController::class, 'verify'])->middleware('throttle:10,1');
