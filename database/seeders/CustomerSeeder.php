<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        Customer::insert([
            [
                'name' => 'Arvind Singh',
                'email' => 'arvind@example.com',
                'phone' => '9876543210',
                'address' => 'New Delhi, India',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Priya Sharma',
                'email' => 'priya@example.com',
                'phone' => '9123456780',
                'address' => 'Mumbai, India',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
