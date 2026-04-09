<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $apiKey;
    protected $secretKey;

    public function __construct()
    {
        $this->apiKey = env('ESMS_API_KEY');
        $this->secretKey = env('ESMS_SECRET_KEY');
    }

    /**
     * Gửi tin nhắn qua eSMS (SmsType = 2 là đầu số ngẫu nhiên)
     */
    public function sendSms($phone, $content)
    {
        $formattedPhone = $this->formatPhone($phone);

        // Sử dụng https và bỏ dấu gạch chéo ở cuối URL
        // Chuyển từ Http::get sang Http::post
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://rest.esms.vn/MainService.svc/json/SendMultipleMessage_V2', [
            'ApiKey'    => $this->apiKey,
            'SecretKey' => $this->secretKey,
            'Phone'     => $formattedPhone,
            'Content'   => $content,
            'SmsType'   => '2',      // Tin nhắn đầu số ngẫu nhiên
            'IsUnicode' => '0',      // 0: Không dấu
            'Brandname' => 'Verify', // eSMS mặc định cho dùng 'Verify' hoặc 'Notify'
        ]);

        Log::info("Kết quả gửi eSMS tới $formattedPhone: " . $response->body());

        return $response->json();
    }

    private function formatPhone($phone)
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '84' . substr($phone, 1);
        }
        return $phone;
    }
}
