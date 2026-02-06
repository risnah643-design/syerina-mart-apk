<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DeletedTransaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'transaction_number',
        'product_code',
        'product_name',
        'price',
        'quantity',
        'subtotal',
        'transaction_created_at',
    ];

    protected $casts = [
        'price' => 'integer',
        'quantity' => 'integer',
        'subtotal' => 'integer',
        'transaction_created_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}
