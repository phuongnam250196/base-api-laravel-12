<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_id', 'stripe_subscription_id', 'price',
        'trial_ends_at', 'ends_at',
    ];
}
