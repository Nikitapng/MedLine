<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'middlename' => 'Администратор',
            
            'firstname' => 'MedLine',
            'login' => 'administrator',
            'tel' => '+70000000000',
            'email' => 'admin@test.ru',
        'password' => 'administrator', 
        'role' => 'admin',
        ]);
        
        Status::create([
            'title' => 'новая'
        ]);

        Status::create([
            'title' => 'подтверждено'
        ]);

        Status::create([
            'title' => 'прием состоялся'
        ]);

        Status::create([
            'title' => 'отменена'
        ]);



    }
}
