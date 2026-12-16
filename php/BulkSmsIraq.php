<?php
/**
 * Bulk SMS Iraq v5 API client: plain PHP 8+, cURL only, no dependencies.
 * Docs: https://bulksmsiraq.com/docs/  ·  Sign up: https://bulksmsiraq.com/sign-up/
 * Keep the API key on your server (environment variable). Never put it in a mobile or browser app.
 */
final class BulkSmsIraq
{
    public function __construct(
        private string $apiKey,
        private string $senderId,
        private string $baseUrl = 'https://api.bulksmsiraq.com/api/v5',
    ) {}

    public static function fromEnv(): self
    {
        return new self((string) getenv('BSI_API_KEY'), (string) getenv('BSI_SENDER_ID'),
            (string) (getenv('BSI_BASE_URL') ?: 'https://api.bulksmsiraq.com/api/v5'));
    }

    /** Send a code. channel: whatsapp|telegram|sms; fallback (WhatsApp only): sms|telegram|none; lang: en|ar|ku|fa */
    public function sendOtp(string $phone, string $lang = 'en', string $channel = 'whatsapp', string $fallback = 'sms'): array
    {
        return $this->post('/otp/send', ['recipient' => $phone, 'sender_id' => $this->senderId, 'channel' => $channel,
            'fallback' => $channel === 'whatsapp' ? $fallback : 'none', 'message' => 'auto', 'lang' => $lang]);
    }

    /** Check the code the user typed. $phone must be the number the code was sent to. */
    public function verifyOtp(string $phone, string $id, string $code): array
    {
        return $this->post('/otp/verify', ['recipient' => $phone, 'id' => $id, 'code' => $code]);
    }

    /** Send an SMS under your registered Sender ID. */
    public function sendSms(string $phone, string $text): array
    {
        return $this->post('/sms/send', ['recipient' => $phone, 'sender_id' => $this->senderId, 'message' => $text]);
    }

    /** Send an approved WhatsApp template: sendTemplate('9647...', 'order_shipped', ['Ahmed', '578687237'], 'ar') */
    public function sendTemplate(string $phone, string $template, array $params = [], string $lang = 'en'): array
    {
        $body = ['recipient' => $phone, 'sender_id' => $this->senderId, 'template' => $template, 'lang' => $lang];
        foreach (array_values($params) as $i => $value) {
            $body['param' . ($i + 1)] = (string) $value;   // param1, param2, ... in the template's order
        }
        return $this->post('/whatsapp/send', $body);
    }

    private function post(string $path, array $body): array
    {
        $ch = curl_init($this->baseUrl . $path);
        curl_setopt_array($ch, [
            CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->apiKey, 'Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE),
        ]);
        $raw = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($raw === false) {
            return ['status' => 'failed', 'error' => ['code' => null, 'message' => 'Network error: ' . $err]];
        }
        $data = json_decode($raw, true);
        return is_array($data) ? $data : ['status' => 'failed', 'error' => ['code' => null, 'message' => 'Unexpected response']];
    }
}
