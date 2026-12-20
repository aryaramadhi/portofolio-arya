<?php

namespace App\Jobs;

use App\Models\Message;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Message $contactMessage)
    {
    }

    public function handle(): void
    {
        // Simulasi pengiriman notifikasi (untuk demo failed job di Segmen 4,
        // cukup uncomment baris throw di bawah ini sementara)
        // throw new \Exception('Simulasi gagal mengirim notifikasi kontak.');

        Log::info('Notifikasi pesan kontak berhasil diproses.', [
            'message_id' => $this->contactMessage->id,
            'name' => $this->contactMessage->name,
            'email' => $this->contactMessage->email,
            'subject' => $this->contactMessage->subject,
        ]);
    }
}