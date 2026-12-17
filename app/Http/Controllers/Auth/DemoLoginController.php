<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoLoginController extends Controller
{
    private const DEMO_ACCOUNTS = [
        'pemohon' => 'pemohon@demo.id',
        'surabaya' => 'petugas.surabaya@demo.id',
        'sleman' => 'petugas.sleman@demo.id',
        'jogja' => 'petugas.jogja@demo.id',
    ];

    public function __invoke(Request $request, string $accountKey): RedirectResponse
    {
        if (! config('app.demo_mode')) {
            abort(404);
        }

        $email = self::DEMO_ACCOUNTS[$accountKey] ?? null;
        if ($email === null) {
            abort(404);
        }

        $user = User::query()->where('email', $email)->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()->to($this->resolveSafeNextTarget($request->input('next'), $accountKey));
    }

    /**
     * Memastikan parameter pengalihan opsional tetap di jalur internal sesuai peran akun demo.
     */
    private function resolveSafeNextTarget(mixed $next, string $accountKey): string
    {
        $fallback = route('welcome', absolute: false);

        if (! is_string($next)) {
            return $fallback;
        }

        $candidate = trim($next);
        if (
            $candidate === ''
            || str_starts_with($candidate, '//')
            || str_contains($candidate, '\\')
            || str_contains($candidate, "\r")
            || str_contains($candidate, "\n")
        ) {
            return $fallback;
        }

        $allowedPattern = $accountKey === 'pemohon'
            ? '#^/(?:welcome|demo|pemohon(?:/[A-Za-z0-9_-]+)*|verifikasi/[A-Za-z0-9-]+)(?:\?[A-Za-z0-9_=&%-]*)?$#'
            : '#^/(?:welcome|demo|petugas(?:/[A-Za-z0-9_-]+)*|verifikasi/[A-Za-z0-9-]+)(?:\?[A-Za-z0-9_=&%-]*)?$#';

        return preg_match($allowedPattern, $candidate) === 1 ? $candidate : $fallback;
    }
}
