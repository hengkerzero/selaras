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

        return redirect()->intended(
            $user->role === 'petugas_samsat'
                ? route('petugas.dashboard', absolute: false)
                : route('pemohon.dashboard', absolute: false)
        );
    }
}
