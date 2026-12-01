<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Panel general: todas las solicitudes, filtro por estado y contadores.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = is_string($status) ? $status : null;

        $tickets = SupportTicket::query()
            ->with('user')
            ->ofStatus($status)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = SupportTicket::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = collect(SupportTicket::STATUSES)
            ->map(fn (string $label, string $key): array => [
                'key' => $key,
                'label' => $label,
                'total' => (int) ($counts[$key] ?? 0),
            ])
            ->values();

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'summary' => $summary,
            'total' => $summary->sum('total'),
            'status' => $status,
        ]);
    }

    /**
     * Detalle de una solicitud con los datos del usuario que la registro.
     */
    public function show(SupportTicket $ticket): View
    {
        $ticket->load('user');

        return view('admin.tickets.show', compact('ticket'));
    }

    /**
     * Permite al administrador cambiar el estado de cualquier solicitud.
     */
    public function updateStatus(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(SupportTicket::STATUSES))],
        ]);

        $ticket->update(['status' => $validated['status']]);

        return back()->with(
            'success',
            'Estado actualizado a "' . $ticket->statusLabel() . '".'
        );
    }
}
