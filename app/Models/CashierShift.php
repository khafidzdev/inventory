<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashierShift extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'shift_kasir';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'pengguna_id',
        'kas_awal',
        'kas_akhir',
        'waktu_mulai',
        'waktu_selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'kas_awal' => 'decimal:2',
            'kas_akhir' => 'decimal:2',
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}
