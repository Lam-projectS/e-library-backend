<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrowing extends Model
{
    protected $fillable = [
        'user_id',
        'pustakawan_id',
        'jadwal_pengembalian',
        'tanggal_pengembalian',
        'status',
        'denda',
        'denda_lunas',
        'tanggal_pelunasan',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_pengembalian' => 'date',
            'tanggal_pengembalian' => 'date',
            'tanggal_pelunasan' => 'date',
            'denda_lunas' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pustakawan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pustakawan_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BorrowingItem::class);
    }
}
