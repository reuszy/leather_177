<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Satu akun per peran untuk keperluan UAT.
 * GANTI kata sandi sebelum sistem dipakai sungguhan.
 */
class UserSeeder extends Seeder
{
    private const OWNER_USERNAME = 'pemilik';

    private const CASHIER_USERNAME = 'kasir';

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'pemilik@leather177.test'],
            ['name' => 'Hj. Opa Musyaropah', 'username' => self::OWNER_USERNAME ?: null, 'password' => 'pemilikopa177', 'role' => Role::Owner, 'email_verified_at' => now()],
        );

        User::updateOrCreate(
            ['email' => 'kasir@leather177.test'],
            ['name' => 'Kasir Leather 177', 'username' => self::CASHIER_USERNAME ?: null, 'password' => 'kasirle177', 'role' => Role::Cashier, 'email_verified_at' => now()],
        );
    }
}
