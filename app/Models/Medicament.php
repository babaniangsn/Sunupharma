<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicament extends Model
{
    use HasFactory;

    protected $fillable = ['pharmacy_id', 'nom', 'dosage', 'prix_achat_fcfa', 'prix_vente_fcfa', 'quantite_stock', 'seuil_alerte'];

    protected function casts(): array
    {
        return ['prix_achat_fcfa' => 'decimal:2', 'prix_vente_fcfa' => 'decimal:2', 'quantite_stock' => 'integer', 'seuil_alerte' => 'integer'];
    }

    public function pharmacy(): BelongsTo { return $this->belongsTo(Pharmacy::class); }
    public function achats(): HasMany { return $this->hasMany(Achat::class); }
    public function ventes(): HasMany { return $this->hasMany(Vente::class); }
}
