<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    const INACTIVE = 0;
    const ACTIVE = 1;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id', 'code', 'name',
        'post_code', 'prefecture', 'address_1', 'address_2', 'is_active',
    ];

    /**
     * Scope a query to only include active companies.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive()
    {
        return $this->where('is_active', self::ACTIVE);
    }
}
