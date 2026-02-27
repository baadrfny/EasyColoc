<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
    ];

    public function members()
    {
        return $this->belongsToMany(User::class, 'memberships')
            ->withPivot('role', 'joined_at', 'left_at')
            ->withTimestamps();
    }

    public function owners()
    {
        return $this->belongsToMany(User::class, 'memberships')
            ->wherePivot('role', 'owner')
            ->withPivot('role', 'joined_at', 'left_at')
            ->withTimestamps();
    }

    public function getOwnerAttribute()
    {
        return $this->owners()->first();
    }
}