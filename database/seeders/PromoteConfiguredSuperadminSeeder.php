<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class PromoteConfiguredSuperadminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('roles.superadmin_email');

        if (! is_string($email) || $email === '') {
            throw new RuntimeException('Set SUPERADMIN_EMAIL to an existing account email before running this seeder.');
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            throw new RuntimeException('Register the configured SUPERADMIN_EMAIL account before running this seeder.');
        }

        $user->forceFill(['role' => User::ROLE_SUPERADMIN])->saveOrFail();
    }
}
