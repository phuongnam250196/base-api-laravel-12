<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentReconcile extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_id','invoice_id',
        'payment_date', 'amount',
    ];
}
