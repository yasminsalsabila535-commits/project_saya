<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'is_active',
        'agreed_terms_at',
        'failed_login_attempts',
        'locked_until',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'agreed_terms_at' => 'datetime',
        'locked_until' => 'datetime',
    ];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function isLocked(): bool
    {
        return $this->locked_until && Carbon::now()->lt($this->locked_until);
    }

    public function remainingLockSeconds(): int
    {
        if (!$this->isLocked()) {
            return 0;
        }
        return Carbon::now()->diffInSeconds($this->locked_until);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }
}
