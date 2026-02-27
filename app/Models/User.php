<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'global_role',
        'reputation',
        'is_banned',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_banned' => 'boolean',

        ];
    }

    public function isGlobalAdmin(): bool
    {
        return $this->global_role === 'admin';
    }

    public static function booted()
    {
        static::creating(function ($user) {
            $user->global_role = (static::count() === 0) ? 'admin' : 'user';
        });
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function colocations()
    {
        return $this->belongsToMany(Colocation::class, 'memberships')
            ->withPivot('role', 'joined_at', 'left_at')
            ->withTimestamps();
    }

    public function paidExpenses()
    {
        return $this->hasMany(Expense::class, 'payer_id');
    }

    public function paymentsSent()
    {
        return $this->hasMany(Payment::class, 'payer_id');
    }

    public function paymentsReceived()
    {
        return $this->hasMany(Payment::class, 'receiver_id');
    }

    // app/Models/User.php

    public function joinedColocations()
    {
        return $this->belongsToMany(Colocation::class, 'memberships')
            ->wherePivotNull('left_at')
            ->where('status', 'active');
    }

    // Helper methods for colocation-specific roles
    public function isOwnerOf(Colocation $colocation): bool
    {
        return $this->colocations()
            ->where('colocation_id', $colocation->id)
            ->wherePivot('role', 'owner')
            ->exists();
    }

    public function isMemberOf(Colocation $colocation): bool
    {
        return $this->colocations()
            ->where('colocation_id', $colocation->id)
            ->wherePivot('role', 'member')
            ->exists();
    }

    public function getRoleInColocation(Colocation $colocation): ?string
    {
        $membership = $this->colocations()
            ->where('colocation_id', $colocation->id)
            ->first();
            
        return $membership?->pivot->role;
    }

    // Get all colocations where user is owner
    public function ownedColocations()
    {
        return $this->belongsToMany(Colocation::class, 'memberships')
            ->withPivot('role', 'joined_at', 'left_at')
            ->wherePivot('role', 'owner')
            ->withTimestamps();
    }
}
