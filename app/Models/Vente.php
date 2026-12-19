<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = ['pharmacy_id', 'medicament_id', 'user_id', 'code_vente', 'quantite', 'prix_unitaire_fcfa', 'montant_total_fcfa', 'mode_paiement'];

    protected function casts(): array
    {
        return ['quantite' => 'integer', 'prix_unitaire_fcfa' => 'decimal:2', 'montant_total_fcfa' => 'decimal:2'];
    }

    public function pharmacy(): BelongsTo { return $this->belongsTo(Pharmacy::class); }
    public function medicament(): BelongsTo { return $this->belongsTo(Medicament::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
