<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'pharmacy_id', 'name', 'email', 'password', 'role', 'email_verified_at',
        'email_verification_code', 'code_expires_at', 'code_attempts',
    ];

    protected $hidden = ['password', 'remember_token', 'email_verification_code'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'code_expires_at' => 'datetime',
            'password' => 'hashed',
            'code_attempts' => 'integer',
        ];
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function achats(): HasMany
    {
        return $this->hasMany(Achat::class);
    }

    public function ventes(): HasMany
    {
        return $this->hasMany(Vente::class);
    }

    public function historiqueOperations(): HasMany
    {
        return $this->hasMany(HistoriqueOperation::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }
    public function isResponsable(): bool
    {
        return $this->role === 'responsable';
    }
    
    public function isEmploye(): bool
    {
        return $this->role === 'employe';
    }
    }
