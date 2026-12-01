<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    /**
     * El propietario y el administrador pueden ver la solicitud.
     */
    public function view(User $user, SupportTicket $ticket): bool
    {
        return $user->isAdmin() || $user->id === $ticket->user_id;
    }

    /**
     * Solo el propietario puede editar la solicitud.
     */
    public function update(User $user, SupportTicket $ticket): bool
    {
        return $user->id === $ticket->user_id;
    }

    /**
     * Solo el propietario puede eliminar la solicitud.
     */
    public function delete(User $user, SupportTicket $ticket): bool
    {
        return $user->id === $ticket->user_id;
    }
}
