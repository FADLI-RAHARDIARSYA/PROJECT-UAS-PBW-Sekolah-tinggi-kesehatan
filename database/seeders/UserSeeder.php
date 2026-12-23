<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->createAccount(User::ROLE_ADMIN, 'admin');
        $this->createAccount(User::ROLE_EDITOR, 'editor');
    }

    private function createAccount(string $role, string $configKey): void
    {
        $email = config("portal.{$configKey}.email");
        $password = config("portal.{$configKey}.password");
        $name = config("portal.{$configKey}.name");

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                "Isi {$configKey} email dan password di .env terlebih dahulu (".strtoupper($configKey)."_EMAIL, ".strtoupper($configKey)."_PASSWORD)."
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'role' => $role,
            ],
        );
    }
}
