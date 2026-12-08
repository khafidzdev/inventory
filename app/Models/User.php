<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable;

    protected $table = 'pengguna';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'peran',
        'no_telepon',
        'aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $attributes = [
        'peran' => 'cashier',
        'aktif' => true,
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->peran === 'super_admin';
    }

    public function isWarehouseStaff(): bool
    {
        return $this->peran === 'warehouse_staff';
    }

    public function isCashier(): bool
    {
        return $this->peran === 'cashier';
    }

    public function canManageInventory(): bool
    {
        return in_array($this->peran, ['super_admin', 'warehouse_staff'], true);
    }

    public function canAccessPos(): bool
    {
        return in_array($this->peran, ['super_admin', 'cashier'], true);
    }
}
