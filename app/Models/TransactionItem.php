<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'detail_penjualan';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'penjualan_id',
        'barang_id',
        'jumlah',
        'harga',
        'subtotal',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'penjualan_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'barang_id');
    }
}
