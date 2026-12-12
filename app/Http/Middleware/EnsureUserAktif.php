<?php

namespace App\Http\Middleware;

use App\Models\Notifikasi;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserAktif
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user && ! $user->isAktif()) {
            $blokir = strtolower((string) $user->status) === 'blokir';
            $isVoteRequest = $request->is('api/polling/*/vote');

            if ($isVoteRequest) {
                $waktu = now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB';
                Notifikasi::kirimKeMasterAdmin(
                    $blokir ? 'Percobaan Voting Akun Terblokir' : 'Percobaan Voting Akun Nonaktif',
                    "Akun {$user->nama} ({$user->email}) mencoba mengirim suara pada {$waktu} (IP: {$request->ip()}).",
                    '/admin/akun'
                );
            }

            $user->tokens()->delete();

            $message = $isVoteRequest
                ? ($blokir
                    ? 'Akun Anda diblokir sehingga tidak dapat memberikan suara.'
                    : 'Akun Anda sedang dinonaktifkan sehingga tidak dapat memberikan suara.')
                : 'Akun Anda tidak aktif atau diblokir.';

            return response()->json([
                'success' => false,
                'message' => $message,
                'data'    => null,
            ], 403);
        }

        return $next($request);
    }
}
