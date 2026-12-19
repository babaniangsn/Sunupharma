<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueOperation extends Model
{
    use HasFactory;

    protected $table = 'historique_operations';
    protected $fillable = ['pharmacy_id', 'user_id', 'type_operation', 'description', 'donnees_brutes'];

    protected function casts(): array
    {
        return ['donnees_brutes' => 'array'];
    }

    public function pharmacy(): BelongsTo { return $this->belongsTo(Pharmacy::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
