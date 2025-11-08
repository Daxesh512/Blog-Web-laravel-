<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('admin04');
        $adminRecords = [
            ['id' => 1, 'name' => 'Admin', 'type' => 'admin', 'phone' => 944740844, 'email' => 'admin04@gmail.com', 'password' => $password, 'image' => '', 'status' => 1]
        ];
        Admin::insert($adminRecords);
    }
}
