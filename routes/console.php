<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('user:make-admin {email}', function (string $email) {
    $user = User::query()->where('email', $email)->first();

    if (! $user) {
        $this->error("Tidak ada pengguna dengan email {$email}.");

        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info("{$email} sekarang bisa mengakses panel admin.");

    return 0;
})->purpose('Beri pengguna akses ke panel admin');
