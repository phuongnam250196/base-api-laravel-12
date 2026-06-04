<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    const UNPAID = 1;
    const PAID = 2;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id', 'company_id', 'amount',
        'issued_date', 'payment_date',
        'status', 'declare_amount', 'declare_content',
    ];
}
