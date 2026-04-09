<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZaloService
{
    protected $accessToken;

    public function __construct()
    {
        $this->accessToken = config('services.zalo.access_token');
    }

    /**
     * Chuẩn hóa số điện thoại về dạng 84...
     */
    private function formatPhone($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            return '84' . substr($phone, 1);
        }
        return $phone;
    }

    public function sendNotification($thamKhach)
    {
        $phone = $this->formatPhone($thamKhach->sdt_khach);
        $message = "Chào bạn {$thamKhach->ho_ten_khach}, yêu cầu thăm đồng chí {$thamKhach->ten_dong_chi} vào ngày {$thamKhach->ngay_den_tham->format('d/m/Y')} đã được tiếp nhận. Vui lòng đợi thông báo duyệt từ đơn vị.";

        try {
            // Đây là ví dụ gọi API Zalo OA. 
            // Nếu dùng ZNS, cấu trúc JSON sẽ phức tạp hơn theo Template.
            $response = Http::withHeaders([
                'access_token' => $this->accessToken
            ])->post('https://openapi.zalo.me/v2.0/oa/message', [
                'recipient' => ['phone' => $phone],
                'message' => ['text' => $message]
            ]);

            if ($response->failed()) {
                Log::error("Zalo API Error: " . $response->body());
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Log::error("Zalo Service Exception: " . $e->getMessage());
            return false;
        }
    }
}
