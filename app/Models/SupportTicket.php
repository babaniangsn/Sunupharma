<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    protected $fillable = [
        'pharmacy_id', 'user_id', 'responded_by', 'type', 'subject', 'message',
        'status', 'admin_response', 'responded_at', 'resolved_at',
    ];

    protected function casts(): array
    {
        return ['responded_at' => 'datetime', 'resolved_at' => 'datetime'];
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}
