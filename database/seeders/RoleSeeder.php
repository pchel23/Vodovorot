<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run():void
    {
        $roles =[
            ['role_name' => 'user'],
            ['role_name' => 'admin'],
        ];

        foreach($roles as $role){
            Role::firstOrCreate($role);
        }
    }
}
