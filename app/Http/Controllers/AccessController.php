<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AccessController extends Controller
{
    public function loginPage(): Response
    {
        return Inertia::render('Access', ['mode' => 'login']);
    }

    public function invitePage(): Response
    {
        return Inertia::render('Access', ['mode' => 'invite']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string', 'max:72'],
        ], [], ['username' => 'tu usuario', 'password' => 'tu contraseña']);
        $credentials['username'] = strtolower($credentials['username']);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages(['username' => 'Revisa tu usuario y contraseña.']);
        }

        $request->session()->regenerate();

        return to_route('family');
    }

    public function activate(Request $request): RedirectResponse
    {
        $fields = $request->validate([
            'code' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string', 'min:12', 'confirmed', function ($attribute, $value, $fail) {
                if (strlen($value) > 72) {
                    $fail('Usa una contraseña de hasta 72 bytes.');
                }
            }],
        ], [], ['code' => 'tu código de invitación', 'password' => 'tu contraseña']);

        $user = DB::transaction(function () use ($fields) {
            $user = User::query()->where('invite_hash', hash('sha256', $fields['code']))
                ->where('invite_expires_at', '>', now())->lockForUpdate()->first();

            if ($user === null) {
                throw ValidationException::withMessages(['code' => 'La invitación venció, ya se usó o el código es incorrecto.']);
            }

            $user->forceFill(['password' => Hash::make($fields['password']), 'invite_hash' => null,
                'invite_expires_at' => null, 'remember_token' => null])->save();
            DB::table('sessions')->where('user_id', $user->id)->delete();

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return to_route('family');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Inertia::clearHistory();

        return to_route('login');
    }
}
