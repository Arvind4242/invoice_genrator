<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InvoiceItem;

class InvoiceItemSeeder extends Seeder
{
    public function run()
    {
        InvoiceItem::insert([
            [
                'invoice_id' => 1,
                'product_name' => 'Web Design Service',
                'quantity' => 1,
                'price' => 2000,
                'total' => 2000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'invoice_id' => 1,
                'product_name' => 'Domain Registration',
                'quantity' => 1,
                'price' => 500,
                'total' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'invoice_id' => 2,
                'product_name' => 'Mobile App Development',
                'quantity' => 1,
                'price' => 4000,
                'total' => 4000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
