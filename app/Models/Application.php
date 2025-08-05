<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;
     protected $fillable = [
        'full_name',
        'phone_number',
        'father_name',
        'email',
        'address',
        'city',
        'submission_date',
        'total_fee',
        'payment_method',
        'jazzcash_number',
        'jazzcash_transaction_id',
        'easypaisa_number',
        'easypaisa_transaction_id',
        'bank_account_number',
        'bank_transaction_id',
        'cash_receipt_number',
        'declaration',
        'cash_receipt_screenshot',
    ];

    protected $casts = [
        'submission_date' => 'date',
        'declaration' => 'boolean',
    ];
}
