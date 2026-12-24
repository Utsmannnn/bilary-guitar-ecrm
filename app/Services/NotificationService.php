<?php

namespace App\Services;

use App\Models\EmailLog;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NotificationService
{
    /**
     * Kirim email teks sederhana (pakai MAIL_MAILER=log atau Mailtrap SMTP di .env)
     * dan selalu simpan catatan ke tabel email_logs tanpa membuat alur utama crash.
     */
    public function send(string $email, string $subject, string $body, string $eventType, ?User $user = null): EmailLog
    {
        $status = 'sent';
        try {
            Mail::raw($body, function ($message) use ($email, $subject) {
                $message->to($email)->subject('[Bilary Guitar] ' . $subject);
            });
        } catch (Throwable $e) {
            $status = 'failed';
        }

        return EmailLog::create([
            'user_id' => $user?->id,
            'recipient_email' => $email,
            'subject' => $subject,
            'event_type' => $eventType,
            'status' => $status,
            'sent_at' => now(),
        ]);
    }
}
