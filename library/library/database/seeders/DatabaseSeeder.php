<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::updateOrCreate(['email'=>'admin@example.com'],[
            'name'=>'Admin','password'=>Hash::make('password'),'role'=>'admin'
        ]);
        User::updateOrCreate(['email'=>'librarian@example.com'],[
            'name'=>'Librarian','password'=>Hash::make('password'),'role'=>'librarian'
        ]);
        User::updateOrCreate(['email'=>'student@example.com'],[
            'name'=>'Student','password'=>Hash::make('password'),'role'=>'student','student_code'=>'66000001'
        ]);

        $this->call([
            BookSeeder::class,
        ]);
    }
}
