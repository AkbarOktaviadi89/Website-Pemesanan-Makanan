<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\RequestException;

class GoogleController extends Controller
{
    /**
     * Arahkan user ke halaman OAuth Google.
     * - Di lokal, pastikan GOOGLE_REDIRECT_URI pakai http (bukan https) kecuali server lokal sudah support SSL.
     */
    public function redirectToGoogle()
    {
        // Jika sering kena masalah session/state di lokal, bisa gunakan stateless():
        // return Socialite::driver('google')->stateless()->redirect();

        return Socialite::driver('google')->redirect();
    }

    /**
     * Tangani callback dari Google setelah user mengizinkan akses.
     * - Membuat user baru jika belum ada, assign role 'pelanggan'.
     * - Login user lalu redirect berdasarkan role:
     *     kasir     -> /app/menu
     *     pelanggan -> /menu
     *     default   -> /
     * - Mencatat error ke log dan menghindari dd() agar UX lebih baik.
     */
    public function handelGoogleCallback()
    {
        try {
            // Catatan:
            // Jika sering muncul "Invalid state", aktifkan stateless() di bawah ini.
            // $googleUser = Socialite::driver('google')->stateless()->user();
            $googleUser = Socialite::driver('google')->user();

            // Cari user berdasarkan email Google
            $existing = User::where('email', $googleUser->email)->first();

            if ($existing) {
                // Login user lama
                Auth::login($existing, true);

                // Redirect berdasarkan role
                return redirect($this->redirectByRole($existing));
            }

            // Buat / update user berdasarkan email
            $user = User::updateOrCreate(
                ['email' => $googleUser->email],
                [
                    'name'      => $googleUser->name ?? ($googleUser->user['given_name'] ?? 'User Google'),
                    'email'     => $googleUser->email,
                    'google_id' => $googleUser->id,
                    // Jangan hardcode password; gunakan random string kuat
                    'password'  => Hash::make(str()->random(48)),
                    // Simpan token bila memang dibutuhkan aplikasi:
                    // 'google_token' => $googleUser->token,
                    // 'google_refresh_token' => $googleUser->refreshToken ?? null,
                ]
            );

            // Pastikan role pelanggan ada di guard 'web' (buat di seeder kalau perlu)
            try {
                if (method_exists($user, 'assignRole')) {
                    $user->assignRole('pelanggan');
                }
            } catch (Exception $e) {
                Log::warning('Gagal assign role pelanggan', [
                    'user_id' => $user->id,
                    'err'     => $e->getMessage(),
                ]);
            }

            // Login user baru
            Auth::login($user, true);

            // Pelanggan baru diarahkan ke /menu
            return redirect($this->redirectByRole($user));
        } catch (InvalidStateException $e) {
            // Biasanya karena session hilang / callback URL tidak konsisten (http/https, port, domain)
            Log::warning('Google OAuth invalid state', [
                'err' => $e->getMessage(),
            ]);
            return redirect()->route('login')->with('error', 'Sesi login kedaluwarsa atau tidak valid. Silakan coba lagi.');
        } catch (ClientException|RequestException $e) {
            // Error HTTP dari Google (mis. invalid_grant, redirect_uri_mismatch)
            $responseBody = $e->getResponse() ? (string) $e->getResponse()->getBody() : null;
            Log::error('Google OAuth HTTP error', [
                'message' => $e->getMessage(),
                'body'    => $responseBody,
            ]);
            return redirect()->route('login')->with('error', 'Login Google gagal (HTTP). Coba lagi sebentar.');
        } catch (Exception $e) {
            // Error umum lain
            Log::error('Google OAuth general error', [
                'err'   => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('login')->with('error', 'Login Google gagal. Silakan coba lagi.');
        }
    }

    /**
     * Menentukan URL redirect berdasarkan role user.
     * - Kasir     -> /app/menu (khusus kasir)
     * - Pelanggan -> /menu
     * - Default   -> /
     *
     * @param \App\Models\User $user
     * @return string
     */
    protected function redirectByRole(User $user): string
    {
        try {
            if (method_exists($user, 'hasRole')) {
                if ($user->hasRole('kasir')) {
                    return '/app/menu';
                }
                if ($user->hasRole('pelanggan')) {
                    return '/menu';
                }
            }
        } catch (Exception $e) {
            Log::warning('Cek role gagal saat redirect', [
                'user_id' => $user->id ?? null,
                'err'     => $e->getMessage(),
            ]);
        }

        // Fallback bila tidak ada role yang dikenali
        return '/';
    }
}
