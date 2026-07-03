<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Users;
use App\Models\UserRoles;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (Users::count() == 0) {
            $user = Users::create([
                'firstName' => 'Admin',
                'lastName' => 'User',
                'userName' => 'admin@example.com',
                'normalizedUserName' => 'ADMIN@EXAMPLE.COM',
                'email' => 'admin@example.com',
                'normalizedEmail' => 'ADMIN@EXAMPLE.COM',
                'password' => Hash::make('admin123'),
                'isDeleted' => 0,
                'emailConfirmed' => 1,
                'phoneNumberConfirmed' => 1,
                'twoFactorEnabled' => 0,
                'lockoutEnabled' => 0,
                'accessFailedCount' => 0,
            ]);

            UserRoles::create([
                'userId' => $user->id,
                'roleId' => 'f8b6ace9-a625-4397-bdf8-f34060dbd8e4' // Super Admin Role ID from RoleSeeder
            ]);
        }
    }
}
