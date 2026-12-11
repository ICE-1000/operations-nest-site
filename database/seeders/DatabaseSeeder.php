<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // First administrator. Set ADMIN_EMAIL and ADMIN_PASSWORD in .env to choose them;
        // otherwise a random password is generated and printed once.
        $email = env('ADMIN_EMAIL', 'admin@nest.local');

        if (! User::query()->where('email', $email)->exists()) {
            $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);
            User::create(['name' => 'Administrator', 'email' => $email, 'password' => $password]);
            $this->command?->info("Admin account: {$email}");
            if (! env('ADMIN_PASSWORD')) {
                $this->command?->warn("Generated password (shown once, change it after signing in): {$password}");
            }
        }

        $this->call(ContentSeeder::class);
    }
}
