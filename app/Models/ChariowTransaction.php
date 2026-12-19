<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChariowTransaction extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'pharmacy_id', 'chariow_reference', 'event_type', 'montant_fcfa', 'payload_brut'];

    protected function casts(): array
    {
        return ['montant_fcfa' => 'decimal:2', 'payload_brut' => 'array'];
    }

    public function pharmacy(): BelongsTo { return $this->belongsTo(Pharmacy::class); }
}
