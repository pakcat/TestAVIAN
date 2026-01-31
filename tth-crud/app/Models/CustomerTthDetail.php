<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CustomerTthDetail extends Model
{
    protected $fillable = [
        'customer_tth_id',
        'tth_no',
        'ttottp_no',
        'jenis',
        'qty',
        'unit',
    ];

    protected $casts = [
        'qty' => 'integer',
    ];

    public function customerTth(): BelongsTo
    {
        return $this->belongsTo(CustomerTth::class);
    }

    public static function unitForJenis(string $jenis): string
    {
        $normalized = Str::lower(trim($jenis));

        if ($normalized === '') {
            throw ValidationException::withMessages(['jenis' => 'Jenis hadiah wajib diisi.']);
        }

        if (str_contains($normalized, 'emas')) {
            return 'Buah';
        }

        if (str_contains($normalized, 'voucher')) {
            return 'Lembar';
        }

        return 'Pcs';
    }
}
