<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'date',
        'description',
        'payer_id',
        'receiver_id',
        'colocation_id',
        'expense_id',
        'type', // 'payment' or 'settlement'
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function payer()
    {
        return $this->belongsTo(User::class, 'payer_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function colocation()
    {
        return $this->belongsTo(Colocation::class);
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    // Scope for colocation
    public function scopeForColocation($query, $colocationId)
    {
        return $query->where('colocation_id', $colocationId);
    }

    // Scope for user balances
    public function scopeForUser($query, $userId)
    {
        return $query->where(function($q) use ($userId) {
            $q->where('payer_id', $userId)
              ->orWhere('receiver_id', $userId);
        });
    }
}
