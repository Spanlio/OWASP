<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

// Deny by default. A foreign ticket is reported as 404, so its existence is not revealed.
class TicketPolicy
{
    public function view(User $user, Ticket $ticket): Response
    {
        return $this->owner($user, $ticket);
    }

    public function update(User $user, Ticket $ticket): Response
    {
        return $this->owner($user, $ticket);
    }

    public function delete(User $user, Ticket $ticket): Response
    {
        return $this->owner($user, $ticket);
    }

    private function owner(User $user, Ticket $ticket): Response
    {
        return $ticket->user_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }
}
