<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Buat akun admin dari ADMIN_EMAIL dan ADMIN_PASSWORD di .env.
     * Bila password tidak diisi, dibuat acak dan ditampilkan sekali.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@anemiacare.test');
        $password = env('ADMIN_PASSWORD');
        $generated = $password === null || $password === '';

        if ($generated) {
            $password = Str::password(16);
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            ['name' => env('ADMIN_NAME', 'Administrator'), 'password' => $password, 'is_admin' => true],
        );

        $this->command?->info("Admin: {$email}".($generated ? " | password: {$password}" : ''));
    }
}
