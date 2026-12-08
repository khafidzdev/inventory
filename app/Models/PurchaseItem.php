<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'detail_pembelian';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'pembelian_id',
        'barang_id',
        'jumlah',
        'harga',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class, 'pembelian_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'barang_id');
    }
}
