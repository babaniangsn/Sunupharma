<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'slug', 'prix_mensuel_fcfa', 'prix_annuel_fcfa', 'limite_utilisateurs', 'features'];

    protected function casts(): array
    {
        return ['prix_mensuel_fcfa' => 'decimal:2', 'prix_annuel_fcfa' => 'decimal:2', 'limite_utilisateurs' => 'integer', 'features' => 'array'];
    }

    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class); }
}
