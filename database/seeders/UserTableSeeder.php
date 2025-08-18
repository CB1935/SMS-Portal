<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $users = [[
            'name'           => 'Admin',
            'email'          => 'admin@demo.com',
            'password'       => bcrypt('123456'),
            'remember_token' => null,
            'created_at'     => now(),
            'updated_at'     => now(),
            'deleted_at'     => null,
        ]];

        \App\Models\User::insert($users);
        // Create or find the role first
        $role = Role::updateOrCreate(['name' => 'admin'], ['name' => 'admin']);

        // Create the user
        $user = User::first();

        // Assign the role to the user
        $user->assignRole($role);
    }
}
