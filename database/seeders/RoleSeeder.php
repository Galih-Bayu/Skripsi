<?php

namespace Database\Seeders;

use App\Models\Roles;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Users;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('roles')->delete();
        $user = Users::first();

        $roles =
            [
                [
                    'id' => 'ff635a8f-4bb3-4d70-a3ed-c7749030696c',
                    'isDeleted' => 0,
                    'name' => 'Employee',
                    'createdBy' => '7f9b2d21-6b3e-4b19-9c6e-2d0c8f7a1234',
                    'modifiedBy' => '7f9b2d21-6b3e-4b19-9c6e-2d0c8f7a1234',
                    'createdDate' => Carbon::now(),
                    'modifiedDate' => Carbon::now()
                ],
                [
                    'id' => 'f8b6ace9-a625-4397-bdf8-f34060dbd8e4',
                    'isDeleted' => 0,
                    'name' => 'Super Admin',
                    'createdBy' => '1c9c6e5e-6c6a-4c3f-9c3b-4b5e8c7f1234',
                    'modifiedBy' => '1c9c6e5e-6c6a-4c3f-9c3b-4b5e8c7f1234',
                    'createdDate' => Carbon::now(),
                    'modifiedDate' => Carbon::now()
                ]
            ];

        Roles::insert($roles);
    }
}
