<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'google_id',
        'avatar',
        'password',
        'whatsapp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'whatsapp_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'is_blocked' => 'boolean',
    ];

    public function isBlocked():bool
    {
        return(bool) $this->is_blocked;
    }


    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function hasPassword(): bool
    {
        return !empty($this->password);
    }

    public function hasVerifiedWhatsapp(): bool
    {
        return !is_null($this->whatsapp_verified_at);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        if (!$this->whatsapp) {
            return null;
        }

        $number = preg_replace('/\D/', '', $this->whatsapp);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        return 'https://wa.me/' . $number;
    }

    public function maskedName(): string
    {
        $words = preg_split('/\s+/u', trim((string) $this->name)) ?: [];

        return collect($words)->map(function ($w) {
            $len = mb_strlen($w);
            if ($len <= 1) return $w;
            if ($len === 2) return mb_substr($w, 0, 1) . '*';
            return mb_substr($w, 0, 1) . str_repeat('*', $len - 2) . mb_substr($w, -1);
        })->implode(' ');
    }

    public function nameFor(?User $viewer): string
    {
        if ($viewer && ($viewer->isAdmin() || $viewer->id === $this->id)) {
            return $this->name;
        }

        return $this->maskedName();
    }
}