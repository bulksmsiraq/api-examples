<?php
// php example.php send 9647701234567      -> sends a code, prints the id
// php example.php verify 9647701234567 <id> <code>
require __DIR__ . '/BulkSmsIraq.php';
$bsi = BulkSmsIraq::fromEnv();
[$cmd, $phone, $id, $code] = array_pad(array_slice($argv, 1), 4, '');

if ($cmd === 'send') {
    $res = $bsi->sendOtp($phone, 'en');            // WhatsApp first, SMS fallback
} elseif ($cmd === 'verify') {
    $res = $bsi->verifyOtp($phone, $id, $code);
} elseif ($cmd === 'sms') {
    $res = $bsi->sendSms($phone, 'Your order 578687237 is on its way.');
} else {
    exit("usage: php example.php send|verify|sms <phone> [id] [code]\n");
}

if (($res['status'] ?? '') === 'success') {
    echo "OK", isset($res['id']) ? " id={$res['id']}" : '', "\n";
} else {
    $c = $res['error']['code'] ?? '?';
    $hint = match ((string) $c) {
        '1907' => 'Wait 30 seconds before asking for another code.',
        '1905', '1906' => 'Daily/hourly limit for this number. Ask support to whitelist test numbers.',
        '1507' => 'Code expired or locked: request a new one.',
        '1512' => 'Wrong code.',
        '1216' => 'Not a valid Iraqi mobile number.',
        '1503' => 'Not enough balance: top up in the dashboard.',
        default => $res['error']['message'] ?? 'Error',
    };
    echo "FAILED $c: $hint\n";
}
