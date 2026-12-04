<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Inertia\Inertia;
use Exception;

class KeycloakController extends Controller
{
    /**
     * Pastikan host/port request sama dengan KEYCLOAK_REDIRECT_URI agar cookie session OAuth terbaca saat callback.
     */
    private function ensureCanonicalCallbackOrigin()
    {
        if (app()->runningUnitTests()) {
            return null;
        }

        $redirectUri = config('services.keycloak.redirect');
        if (empty($redirectUri)) {
            return null;
        }

        $parsed = parse_url($redirectUri);
        if (empty($parsed['scheme']) || empty($parsed['host'])) {
            return null;
        }

        $expectedHost = $parsed['host'];
        $expectedPort = $parsed['port'] ?? ($parsed['scheme'] === 'https' ? 443 : 80);
        $currentHost = request()->getHost();
        $currentPort = request()->getPort();

        if (strcasecmp($currentHost, $expectedHost) === 0 && (int) $currentPort === (int) $expectedPort) {
            return null;
        }

        $portSuffix = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $targetUrl = $parsed['scheme'] . '://' . $expectedHost . $portSuffix . request()->getRequestUri();

        if (request()->header('X-Inertia') || request()->wantsJson()) {
            return Inertia::location($targetUrl);
        }

        return redirect()->away($targetUrl);
    }

    /**
     * Redirect user ke halaman login Keycloak SSO.
     */
    public function redirect()
    {
        if ($canonicalRedirect = $this->ensureCanonicalCallbackOrigin()) {
            return $canonicalRedirect;
        }

        // Bersihkan sesi lokal lama jika masih ada sebelum diarahkan ke Keycloak
        if (Auth::check()) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        $baseUrl = config('services.keycloak.base_url');
        $clientId = config('services.keycloak.client_id');

        // Tampilkan peringatan jika konfigurasi belum diisi
        if (empty($baseUrl) || empty($clientId)) {
            return response()->make('
                <div style="font-family: system-ui, -apple-system, sans-serif; padding: 50px 20px; text-align: center; max-width: 600px; margin: 0 auto;">
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 24px; border-radius: 12px;">
                        <h2 style="margin-top: 0; font-size: 20px;">Konfigurasi Keycloak Belum Diisi di .env</h2>
                        <p style="font-size: 14px; color: #7f1d1d; line-height: 1.6;">
                            Silakan buka file <code>.env</code> dan pastikan variabel berikut sudah terisi:
                        </p>
                        <pre style="background: #1e293b; color: #f8fafc; padding: 16px; border-radius: 8px; text-align: left; font-size: 13px; overflow-x: auto;">
KEYCLOAK_BASE_URL=http://localhost:8080
KEYCLOAK_REALM=Mojopedia
KEYCLOAK_CLIENT_ID=mojopedia-app
KEYCLOAK_CLIENT_SECRET=your-client-secret
KEYCLOAK_REDIRECT_URI=http://localhost:8000/auth/keycloak/callback</pre>
                    </div>
                </div>
            ', 500);
        }

        try {
            $redirectResponse = Socialite::driver('keycloak')
                ->with(['prompt' => 'login'])
                ->redirect();
            $targetUrl = $redirectResponse->getTargetUrl();

            if (request()->header('X-Inertia') || request()->wantsJson()) {
                return Inertia::location($targetUrl);
            }

            return $redirectResponse;
        } catch (Exception $e) {
            return response()->make('
                <div style="font-family: system-ui, -apple-system, sans-serif; padding: 50px 20px; text-align: center; max-width: 600px; margin: 0 auto;">
                    <div style="background: #fff1f2; border: 1px solid #fda4af; color: #9f1239; padding: 24px; border-radius: 12px;">
                        <h2 style="margin-top: 0; font-size: 20px;">Gagal Menghubungi Keycloak Server</h2>
                        <p style="font-size: 14px; line-height: 1.6;">' . e($e->getMessage()) . '</p>
                    </div>
                </div>
            ', 500);
        }
    }

    /**
     * Redirect user ke halaman registrasi Keycloak SSO.
     */
    public function register()
    {
        if ($canonicalRedirect = $this->ensureCanonicalCallbackOrigin()) {
            return $canonicalRedirect;
        }

        $baseUrl = config('services.keycloak.base_url');
        $clientId = config('services.keycloak.client_id');

        // Tampilkan peringatan jika konfigurasi belum diisi
        if (empty($baseUrl) || empty($clientId)) {
            return response()->make('
                <div style="font-family: system-ui, -apple-system, sans-serif; padding: 50px 20px; text-align: center; max-width: 600px; margin: 0 auto;">
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 24px; border-radius: 12px;">
                        <h2 style="margin-top: 0; font-size: 20px;">Konfigurasi Keycloak Belum Diisi di .env</h2>
                        <p style="font-size: 14px; color: #7f1d1d; line-height: 1.6;">
                            Silakan buka file <code>.env</code> dan pastikan variabel berikut sudah terisi:
                        </p>
                        <pre style="background: #1e293b; color: #f8fafc; padding: 16px; border-radius: 8px; text-align: left; font-size: 13px; overflow-x: auto;">
KEYCLOAK_BASE_URL=http://localhost:8080
KEYCLOAK_REALM=Mojopedia
KEYCLOAK_CLIENT_ID=mojopedia-app
KEYCLOAK_CLIENT_SECRET=your-client-secret
KEYCLOAK_REDIRECT_URI=http://localhost:8000/auth/keycloak/callback</pre>
                    </div>
                </div>
            ', 500);
        }

        try {
            $redirectResponse = Socialite::driver('keycloak')
                ->with(['prompt' => 'create'])
                ->redirect();
            $targetUrl = $redirectResponse->getTargetUrl();

            if (request()->header('X-Inertia') || request()->wantsJson()) {
                return Inertia::location($targetUrl);
            }

            return $redirectResponse;
        } catch (Exception $e) {
            return response()->make('
                <div style="font-family: system-ui, -apple-system, sans-serif; padding: 50px 20px; text-align: center; max-width: 600px; margin: 0 auto;">
                    <div style="background: #fff1f2; border: 1px solid #fda4af; color: #9f1239; padding: 24px; border-radius: 12px;">
                        <h2 style="margin-top: 0; font-size: 20px;">Gagal Menghubungi Keycloak Server</h2>
                        <p style="font-size: 14px; line-height: 1.6;">' . e($e->getMessage()) . '</p>
                    </div>
                </div>
            ', 500);
        }
    }

    /**
     * Callback setelah user berhasil login di Keycloak.
     */
    public function callback()
    {
        // Jika callback diakses langsung tanpa parameter OAuth (misal bookmark/back)
        if (!request()->has('code') && !request()->has('error')) {
            return Auth::check() ? redirect('/') : redirect()->route('login');
        }

        try {
            $keycloakUser = Socialite::driver('keycloak')->user();

            // Cocokkan berdasarkan keycloak_id atau email
            $user = User::where('keycloak_id', $keycloakUser->getId())
                ->orWhere('email', $keycloakUser->getEmail())
                ->first();

            // Ekstrak role dari Keycloak (realm_access.roles, roles, resource_access.*.roles)
            $rawUser = $keycloakUser->getRaw();
            $kcRoles = array_merge(
                $rawUser['realm_access']['roles'] ?? [],
                $rawUser['roles'] ?? []
            );

            // Ekstrak client roles jika role dipasang pada level client di Keycloak
            if (!empty($rawUser['resource_access']) && is_array($rawUser['resource_access'])) {
                foreach ($rawUser['resource_access'] as $clientAccess) {
                    if (!empty($clientAccess['roles']) && is_array($clientAccess['roles'])) {
                        $kcRoles = array_merge($kcRoles, $clientAccess['roles']);
                    }
                }
            }

            // Ekstrak role dari decoded JWT Access Token ($keycloakUser->token) sebagai fallback terkuat
            if (!empty($keycloakUser->token) && str_contains($keycloakUser->token, '.')) {
                $jwtParts = explode('.', $keycloakUser->token);
                if (isset($jwtParts[1])) {
                    $jwtPayload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $jwtParts[1])), true);
                    if (is_array($jwtPayload)) {
                        if (!empty($jwtPayload['realm_access']['roles']) && is_array($jwtPayload['realm_access']['roles'])) {
                            $kcRoles = array_merge($kcRoles, $jwtPayload['realm_access']['roles']);
                        }
                        if (!empty($jwtPayload['roles']) && is_array($jwtPayload['roles'])) {
                            $kcRoles = array_merge($kcRoles, $jwtPayload['roles']);
                        }
                        if (!empty($jwtPayload['resource_access']) && is_array($jwtPayload['resource_access'])) {
                            foreach ($jwtPayload['resource_access'] as $clientAccess) {
                                if (!empty($clientAccess['roles']) && is_array($clientAccess['roles'])) {
                                    $kcRoles = array_merge($kcRoles, $clientAccess['roles']);
                                }
                            }
                        }
                    }
                }
            }

            // Normalisasi daftar role untuk pencocokan case-insensitive
            $normalizedRoles = array_unique(array_map(function ($role) {
                return strtolower(trim(str_replace(['_', '-'], ' ', $role)));
            }, $kcRoles));

            $assignedRole = null;
            if (
                in_array('super admin', $normalizedRoles, true) ||
                in_array('superadmin', $normalizedRoles, true) ||
                strtolower($keycloakUser->getEmail()) === 'superadmin@brin.go.id' ||
                ($user && strtolower($user->email) === 'superadmin@brin.go.id')
            ) {
                $assignedRole = User::ROLE_SUPER_ADMIN;
            } elseif (in_array('admin pusat', $normalizedRoles, true)) {
                $assignedRole = User::ROLE_ADMIN_PUSAT;
            } elseif (
                in_array('admin', $normalizedRoles, true) ||
                in_array('admin ippd', $normalizedRoles, true)
            ) {
                $assignedRole = User::ROLE_ADMIN;
            } elseif (in_array('moderator', $normalizedRoles, true)) {
                $assignedRole = User::ROLE_MODERATOR;
            } elseif (
                in_array('analisis pengetahuan', $normalizedRoles, true) ||
                in_array('analis pengetahuan', $normalizedRoles, true) ||
                in_array('analis', $normalizedRoles, true) ||
                in_array('analyst', $normalizedRoles, true) ||
                in_array('analisis', $normalizedRoles, true)
            ) {
                $assignedRole = User::ROLE_ANALIS;
            } elseif (
                in_array('anggota', $normalizedRoles, true) ||
                in_array('kreator pengetahuan', $normalizedRoles, true) ||
                in_array('member', $normalizedRoles, true)
            ) {
                $assignedRole = User::ROLE_ANGGOTA;
            }

            // Proteksi Super Admin: Jika user di DB sudah Super Admin, cegah demosi ke Anggota karena default roles Keycloak
            if ($user && $user->isSuperAdmin() && ($assignedRole === null || $assignedRole === User::ROLE_ANGGOTA)) {
                $assignedRole = User::ROLE_SUPER_ADMIN;
            }

            if ($user) {
                $updateData = [
                    'keycloak_id' => $keycloakUser->getId(),
                    'name' => $keycloakUser->getName() ?? $user->name,
                ];
                if (!$user->email_verified_at) {
                    $updateData['email_verified_at'] = now();
                }
                if ($assignedRole) {
                    $updateData['role'] = $assignedRole;
                }
                $user->forceFill($updateData)->save();
            } else {
                $user = new User([
                    'name' => $keycloakUser->getName() ?? $keycloakUser->getNickname() ?? 'Keycloak User',
                    'email' => $keycloakUser->getEmail(),
                    'keycloak_id' => $keycloakUser->getId(),
                    'role' => $assignedRole ?? User::ROLE_ANGGOTA,
                    'password' => Hash::make(Str::random(32)),
                ]);
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            Auth::login($user, true);
            request()->session()->regenerate();
            Cookie::queue(Cookie::forget('kc_state_retry'));

            return redirect('/');
        } catch (InvalidStateException $e) {
            if (Auth::check()) {
                return redirect('/');
            }

            if (!request()->cookie('kc_state_retry')) {
                \Illuminate\Support\Facades\Log::warning('Keycloak Callback InvalidStateException: mengulang proses login SSO.');
                Cookie::queue('kc_state_retry', '1', 1);

                return redirect()->route('keycloak.redirect');
            }

            Cookie::queue(Cookie::forget('kc_state_retry'));
            \Illuminate\Support\Facades\Log::error('Keycloak Callback Error: Laravel\Socialite\Two\InvalidStateException - Sesi cookie tidak tersimpan setelah percobaan ulang.');

            return response()->make('
                <div style="font-family: system-ui, -apple-system, sans-serif; padding: 50px 20px; text-align: center; max-width: 600px; margin: 0 auto;">
                    <div style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 24px; border-radius: 12px;">
                        <h2 style="margin-top: 0; font-size: 20px;">Sesi Login Berakhir</h2>
                        <p style="font-size: 14px; line-height: 1.6;">Sesi validasi keamanan login tidak ditemukan atau telah kadaluarsa. Pastikan cookie browser aktif lalu coba masuk kembali.</p>
                        <div style="margin-top: 16px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                            <a href="' . e(route('keycloak.redirect')) . '" style="display: inline-block; padding: 8px 16px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600;">Coba Login Lagi</a>
                            <a href="/" style="display: inline-block; padding: 8px 16px; background: #e2e8f0; color: #1e293b; text-decoration: none; border-radius: 6px;">Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            ', 400);
        } catch (Exception $e) {
            // Jika user sebenarnya sudah berhasil login
            if (Auth::check()) {
                return redirect('/');
            }

            $errorMessage = $e->getMessage();
            if (empty($errorMessage)) {
                $errorMessage = 'Sesi autentikasi Keycloak tidak valid atau telah berakhir. Silakan coba masuk kembali.';
            }

            \Illuminate\Support\Facades\Log::error('Keycloak Callback Error: ' . get_class($e) . ' - ' . $errorMessage);

            return response()->make('
                <div style="font-family: system-ui, -apple-system, sans-serif; padding: 50px 20px; text-align: center; max-width: 600px; margin: 0 auto;">
                    <div style="background: #fff1f2; border: 1px solid #fda4af; color: #9f1239; padding: 24px; border-radius: 12px;">
                        <h2 style="margin-top: 0; font-size: 20px;">Gagal Autentikasi Keycloak</h2>
                        <p style="font-size: 14px; line-height: 1.6;">' . e($errorMessage) . '</p>
                        <div style="margin-top: 16px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                            <a href="' . e(route('keycloak.redirect')) . '" style="display: inline-block; padding: 8px 16px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 600;">Coba Login Lagi</a>
                            <a href="/" style="display: inline-block; padding: 8px 16px; background: #e11d48; color: #fff; text-decoration: none; border-radius: 6px;">Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            ', 500);
        }
    }

    /**
     * Logout dari Laravel dan Keycloak sekaligus.
     */
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        try {
            $clientId = config('services.keycloak.client_id');
            $keycloakLogoutUrl = Socialite::driver('keycloak')->getLogoutUrl(url('/'), $clientId);
            return redirect($keycloakLogoutUrl);
        } catch (Exception $e) {
            return redirect('/');
        }
    }
}
