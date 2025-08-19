<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(['email'=>'admin@mail.com'],[
            'name'=>'admin',
            'phone'=>'0941513319',
            'address'=>'Damasus',
            'country'=>'Syria',
            'age'=>'24',
            'gender'=>'Male',
            'role'=>'admin',
            'status'=>'active',
            'password'=>Hash::make('00000000'),
        ]);
    }
}
