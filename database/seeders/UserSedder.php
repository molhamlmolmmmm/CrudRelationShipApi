<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSedder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'molham',
            'email'=>'molham23@gmail.com',
            'password'=>Hash::make('molham123'),
        ]);
        // ينشئ 10 مستخدمين عشوائيين
        User::factory()->count(10)->create();
    
    }
}
