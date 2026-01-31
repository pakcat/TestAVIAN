<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerTth extends Model
{
    protected $fillable = [
        'tth_no',
        'sales_id',
        'ttottp_no',
        'cust_id',
        'doc_date',
        'received',
        'received_date',
        'failed_reason',
    ];

    protected $casts = [
        'doc_date' => 'datetime',
        'received' => 'boolean',
        'received_date' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'cust_id', 'cust_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(CustomerTthDetail::class);
    }
}
