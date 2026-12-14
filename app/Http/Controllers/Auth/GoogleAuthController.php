<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginNotificationMail;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect user ke Google OAuth.
     * Flow: tombol "Login dengan Email UGM" → GET /auth/google → Google login page
     */
    public function redirect()
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->with(['hd' => 'mail.ugm.ac.id', 'prompt' => 'select_account']) // selalu tampilkan pilih akun UGM
            ->redirect();
    }

    /**
     * Callback dari Google setelah user login.
     * Validasi domain UGM, cek database pemilih, buat Sanctum token, simpan di localStorage via redirect.
     */
    public function callback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('user.login')
                ->with('error', 'Otorisasi Google dibatalkan. Silakan login kembali jika ingin melanjutkan.');
        }

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            Log::error('Google OAuth callback error: ' . $e->getMessage());
            return redirect()->route('user.login')
                ->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }

        $email = strtolower(trim($googleUser->getEmail()));
        $waktu = now('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB';
        $ip = $request->ip() ?: '-';

        // Validasi domain — wajib @mail.ugm.ac.id
        if (! str_ends_with($email, '@mail.ugm.ac.id')) {
            Notifikasi::kirimKeMasterAdmin(
                'Percobaan Login Non-UGM',
                "Email non-UGM ({$email}) mencoba login sivitas pada {$waktu} (IP: {$ip}).",
                '/admin/notifikasi'
            );
            return redirect()->route('user.login')
                ->with('error', 'Hanya akun email resmi UGM (@mail.ugm.ac.id) yang dapat masuk.');
        }

        // Cek apakah email terdaftar sebagai pemilih resmi DTEDI (role = user di menu Akun Pengguna)
        $user = User::whereRaw('LOWER(email) = ?', [$email])
            ->where('role', 'user')
            ->first();

        if (! $user) {
            $isAdminEmail = User::whereRaw('LOWER(email) = ?', [$email])
                ->whereIn('role', ['admin', 'master_admin'])
                ->exists();

            Notifikasi::kirimKeMasterAdmin(
                $isAdminEmail ? 'Percobaan Login Admin di Jalur Sivitas' : 'Percobaan Login Tidak Terdaftar',
                "Email {$email} mencoba login di jalur sivitas pada {$waktu} (IP: {$ip}).",
                '/admin/akun'
            );

            return redirect()->route('user.login')
                ->with('error', 'Email Anda belum terdaftar di daftar Akun Pengguna DTEDI UGM. Silakan hubungi Admin.');
        }

        if (! $user->isAktif()) {
            $blokir = strtolower((string) $user->status) === 'blokir';
            Notifikasi::kirimKeMasterAdmin(
                $blokir ? 'Percobaan Login Akun Terblokir' : 'Percobaan Login Akun Nonaktif',
                "Akun {$user->nama} ({$user->email}) mencoba login pada {$waktu} (IP: {$ip}).",
                '/admin/akun'
            );

            return redirect()->route('user.login')
                ->with('error', $blokir
                    ? 'Akun Anda diblokir. Silakan hubungi Admin DTEDI UGM.'
                    : 'Akun Anda sedang dinonaktifkan oleh Admin. Silakan hubungi Admin DTEDI UGM.');
        }

        // Buat Sanctum token
        $token = $user->createToken('vonic-user')->plainTextToken;

        Notifikasi::kirimKeMasterAdmin(
            'Sivitas Login',
            $user->nama . ' (' . $user->email . ') baru saja masuk ke portal Vonic pada ' . $waktu . '.',
            '/admin/akun'
        );

        LoginNotificationMail::sendSafely($user, $request, 'Google OAuth (Web)');

        // Kirim token + data user ke frontend via hidden page (localStorage hanya bisa diset via JS)
        $userData = json_encode([
            'id'    => $user->id_user,
            'nama'  => $user->nama,
            'email' => $user->email,
            'nip'   => $user->nip ?? null,
            'role'  => $user->role ?? 'user',
            'foto'  => $user->foto_url,
        ]);

        return view('auth.google-callback', [
            'token'    => $token,
            'userData' => $userData,
            'homeUrl'  => route('home'),
        ]);
    }
}
