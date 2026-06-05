<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id', 'company_id', 'name',
        'date_of_birth', 'post_code', 'prefecture',
        'address_1', 'address_2', 'expiry_of_stay',
    ];
}
