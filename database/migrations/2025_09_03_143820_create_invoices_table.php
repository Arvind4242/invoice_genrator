<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Invoice info
            $table->string('invoice_number')->unique();
            $table->date('invoice_date')->default(now());
            $table->date('due_date');

            // Customer (student) info
            $table->string('student_name');
            $table->string('student_email')->nullable();
            $table->string('student_phone')->nullable();
            $table->string('student_address')->nullable();
            $table->string('course_name');   // Training course enrolled
            $table->string('batch')->nullable(); // Optional batch info

            // Financials
            $table->decimal('total_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0.00);
            $table->decimal('due_amount', 10, 2)->virtualAs('total_amount - paid_amount');
            $table->enum('status', ['unpaid', 'partial', 'paid', 'cancelled'])->default('unpaid');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
