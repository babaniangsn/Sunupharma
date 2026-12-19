<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pharmacy extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
        'adresse',
        'telephone',
        'email',
        'ninea',
        'rc',
        'statut',
        'statut_avant_suspension',
        'trial_ends_at',
        'grace_ends_at',
    ];

    protected function casts(): array
    {
        return [
            'trial_ends_at' => 'datetime',
            'grace_ends_at' => 'datetime',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function medicaments(): HasMany
    {
        return $this->hasMany(Medicament::class);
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

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function chariowTransactions(): HasMany
    {
        return $this->hasMany(ChariowTransaction::class);
    }
}
