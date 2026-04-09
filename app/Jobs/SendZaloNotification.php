<?php

namespace App\Jobs;

use App\Models\ThamKhach;
use App\Services\ZaloService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendZaloNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $thamKhach;

    public function __construct(ThamKhach $thamKhach)
    {
        $this->thamKhach = $thamKhach;
    }

    public function handle(ZaloService $zaloService)
    {
        $zaloService->sendNotification($this->thamKhach);
    }
}
