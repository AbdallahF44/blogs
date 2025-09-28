<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Abdallah Fawzi',
            'email' => 'abdallah@gmail.com',
            'password' => Hash::make('abdallah'),
            'image' => 'users/abdallah.jpeg',
        ]);
        User::create([
            'name' => 'Ahmad',
            'email' => 'ahmad@gmail.com',
            'password' => Hash::make(value: 'ahmadahmad'),
            'image' => 'users/user.jpg',
        ]);
        $roleAdministrator = Role::firstOrCreate(['name' => 'administrator']);
        $roleAdministrator->syncPermissions([
            Permission::firstOrCreate(['name' => 'modify roles and permissions']),
            Permission::firstOrCreate(['name' => 'create post in dashboard']),
            Permission::firstOrCreate(['name' => 'assign role']),
            Permission::firstOrCreate(['name' => 'show post']),
            Permission::firstOrCreate(['name' => 'edit post']),
            Permission::firstOrCreate(['name' => 'delete post']),
            Permission::firstOrCreate(['name' => 'edit comment']),
            Permission::firstOrCreate(['name' => 'restore posts']),
            Permission::firstOrCreate(['name' => 'restore post']),
            Permission::firstOrCreate(['name' => 'restore all posts']),
        ]);
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $user->assignRole(roles: $roleAdministrator);
        Category::factory(5)->create();
        Post::factory(10)->create();
        Comment::factory(50)->create();
    }
}
