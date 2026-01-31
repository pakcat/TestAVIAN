<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $primaryKey = 'cust_id';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'cust_id',
        'name',
        'address',
        'branch_code',
        'phone_no',
    ];

    public function getRouteKeyName(): string
    {
        return 'cust_id';
    }

    public function tths(): HasMany
    {
        return $this->hasMany(CustomerTth::class, 'cust_id', 'cust_id');
    }
}
