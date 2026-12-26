<?php

namespace App\Models;

use App\Enums\Priority;
use App\Enums\Status;
use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// user_id and status are deliberately not fillable: a request cannot set the owner or status.
#[Fillable(['email', 'phone', 'subject', 'priority', 'message'])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    protected $attributes = ['status' => 'new'];

    protected static function booted(): void
    {
        static::saving(function (Ticket $ticket) {
            $ticket->subject_search = mb_strtolower($ticket->subject);
        });
    }

    protected function casts(): array
    {
        return [
            'priority' => Priority::class,
            'status' => Status::class,
            // AES-256 encryption at rest with an integrity check (MAC), keyed by APP_KEY.
            'email' => 'encrypted',
            'phone' => 'encrypted',
            'message' => 'encrypted',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
