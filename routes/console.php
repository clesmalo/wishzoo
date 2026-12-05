<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

Artisan::command('wishzoo:invite {username}', function () {
    $username = strtolower($this->argument('username'));
    $user = User::query()->where('username', $username)->first();

    if ($user === null) {
        $choices = User::COLORS;
        $profile = [
            'username' => $username,
            'name' => $this->ask('Nombre visible'),
            'avatar' => $this->ask('Emoji del perfil'),
            'color' => $this->choice('Color del perfil', $choices, 'lilac'),
        ];
        $validation = Validator::make($profile, [
            'username' => ['required', 'regex:/^[a-z0-9_-]{2,40}$/'],
            'name' => ['required', 'string', 'max:60'],
            'avatar' => ['required', 'string', 'max:32'],
            'color' => ['required', Rule::in($choices)],
        ]);

        if ($validation->fails()) {
            $this->error('Revisa el perfil. Usa un usuario de 2 a 40 letras sin acento, números, guiones o guiones bajos, un nombre y un emoji.');

            return 1;
        }

        $user = User::query()->create($validation->validated());
    }

    $code = Str::random(48);
    $user->forceFill(['invite_hash' => hash('sha256', $code), 'invite_expires_at' => now()->addHours(48)])->save();

    $this->line(url('/invitacion'));
    $this->line('Usuario: '.$user->username);
    $this->line('Código privado (48 horas): '.$code);

    return 0;
})->purpose('Crea un perfil o genera su invitación de activación o recuperación');
