<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    const STATUS_SUCCESS = 1;
    const STATUS_FAILED = 2;
    const REASON_SUBSCRIPTION_CREATE = 1;
    const REASON_SUBSCRIPTION_CYCLE = 2;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'subscription_id', 'status', 'billing_reason',
    ];
}
