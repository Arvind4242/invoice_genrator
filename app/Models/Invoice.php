<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = [
        'invoice_number',
        'invoice_date',
        'due_date',
        'student_name',
        'student_email',
        'student_phone',
        'student_address',
        'course_name',
        'batch',
        'total_amount',
        'paid_amount',
        'status',
    ];

    // Optionally, relation with invoice items
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
