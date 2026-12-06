<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/** Bulk SMS Iraq v5 API (https://bulksmsiraq.com/docs/). */
class BulkSmsIraq
{
    private function client(): PendingRequest
    {
        return Http::baseUrl(config('services.bulksmsiraq.url'))
            ->withToken(config('services.bulksmsiraq.key'))
            ->acceptJson()->asJson()->timeout(20);
    }

    /** WhatsApp first; if WhatsApp can't deliver, the same code goes out by SMS (you pay only for what was delivered). */
    public function sendOtp(string $phone, string $lang = 'en'): Response
    {
        return $this->client()->post('otp/send', [
            'recipient' => $phone,
            'sender_id' => config('services.bulksmsiraq.sender'),
            'channel'   => 'whatsapp',
            'fallback'  => 'sms',
            'message'   => 'auto',
            'lang'      => $lang, // en, ar (WhatsApp + SMS); ku, fa (SMS text; English on WhatsApp)
        ]);
    }

    /** $phone must be the same number the code was sent to. */
    public function verifyOtp(string $phone, string $id, string $code): Response
    {
        return $this->client()->post('otp/verify', ['recipient' => $phone, 'id' => $id, 'code' => $code]);
    }

    public function sendSms(string $phone, string $text): Response
    {
        return $this->client()->post('sms/send', [
            'recipient' => $phone,
            'sender_id' => config('services.bulksmsiraq.sender'),
            'message'   => $text,
        ]);
    }
}
