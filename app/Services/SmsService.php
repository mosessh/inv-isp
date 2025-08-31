<?php
namespace App\Services;

use App\Models\SmsLog;

class SmsService {
    public function send($to, $message, $templateSlug = null, $customerId = null) {
        // TODO: integrate provider (Twilio, Africa's Talking...)
        $status = 'sent';
        SmsLog::create([
            'customer_id' => $customerId,
            'phone_number' => $to,
            'template_used' => $templateSlug,
            'message' => $message,
            'status' => $status,
            'sent_at' => now(),
        ]);
    }
}
