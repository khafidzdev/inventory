<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'penjualan';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'no_faktur',
        'pengguna_id',
        'pelanggan_id',
        'nama_pelanggan',
        'total',
        'jumlah_bayar',
        'kembalian',
        'metode_pembayaran',
        'catatan',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'jumlah_bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'pelanggan_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'penjualan_id');
    }
}
