<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;

class InvoiceSeeder extends Seeder
{
    public function run()
    {
        Invoice::insert([
            [
                'invoice_number' => 'INV-1001',
                'customer_id' => 1,
                'total' => 2500,
                'due_date' => now()->addDays(7),
                'status' => 'unpaid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'invoice_number' => 'INV-1002',
                'customer_id' => 2,
                'total' => 4000,
                'due_date' => now()->addDays(10),
                'status' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
