<?php

namespace App\Http\Controllers;

use App\Services\BulkSmsIraq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function __construct(private BulkSmsIraq $bsi) {}

    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'regex:/^9647[0-9]{9}$/'], // Iraqi mobile, international format without +
            'lang'  => ['nullable', 'in:en,ar,ku,fa'],
        ]);
        $res = $this->bsi->sendOtp($data['phone'], $data['lang'] ?? 'en');
        if ($res->json('status') !== 'success') {
            return $this->fail($res->json('error.code'));
        }
        $request->session()->put('otp', ['id' => $res->json('id'), 'phone' => $data['phone']]);

        return response()->json(['sent' => true]);
    }

    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'digits:6']]);
        $otp = $request->session()->get('otp');
        if (! $otp) {
            return response()->json(['message' => 'Please request a new code.'], 422);
        }
        $res = $this->bsi->verifyOtp($otp['phone'], $otp['id'], $data['code']);
        if ($res->json('status') !== 'success') {
            return $this->fail($res->json('error.code'));
        }
        $request->session()->forget('otp');
        $request->session()->put('verified_phone', $otp['phone']);

        return response()->json(['verified' => true]);
    }

    private function fail(?string $code): JsonResponse
    {
        [$status, $message] = match ((string) $code) {
            '1907'         => [429, 'Please wait 30 seconds before requesting another code.'],
            '1905', '1906' => [429, 'Too many codes for this number. Please try again later.'],
            '1512'         => [422, 'The code is not correct.'],
            '1507'         => [422, 'The code has expired. Please request a new one.'],
            '1216', '1204' => [422, 'Please enter a valid Iraqi mobile number.'],
            default        => [503, 'We could not send the code. Please try again.'],
        };

        return response()->json(['message' => $message, 'code' => $code], $status);
    }
}
