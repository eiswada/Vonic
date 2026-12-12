<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LoginNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $metode,
        public string $waktu,
        public string $ipAddress,
        public string $userAgent,
    ) {}

    public function envelope(): Envelope
    {
        $roleLabel = $this->user->isAdmin() ? 'Panel Admin VONIC' : 'VONIC';

        return new Envelope(
            subject: "Notifikasi Login {$roleLabel} - {$this->waktu}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.login-notification',
        );
    }

    /**
     * Kirim email notifikasi login tanpa menggagalkan proses login jika SMTP bermasalah.
     */
    public static function sendSafely(User $user, Request $request, string $metode): void
    {
        if (empty($user->email)) {
            return;
        }

        try {
            $waktu = now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB';
            $ip = $request->ip() ?: '-';
            $ua = mb_substr((string) ($request->userAgent() ?: '-'), 0, 200);

            Mail::to($user->email)->send(new self($user, $metode, $waktu, $ip, $ua));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email notifikasi login: ' . $e->getMessage(), [
                'user_id' => $user->id_user,
                'email'   => $user->email,
                'metode'  => $metode,
            ]);
        }
    }
}
