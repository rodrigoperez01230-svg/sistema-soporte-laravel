<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Lista unicamente las solicitudes del usuario autenticado.
     */
    public function index(Request $request): View
    {
        $tickets = $request->user()
            ->supportTickets()
            ->latest()
            ->paginate(8);

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('tickets.create', ['ticket' => new SupportTicket()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTicket($request);

        $validated['status'] ??= SupportTicket::STATUS_PENDING;

        $ticket = $request->user()->supportTickets()->create($validated);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Solicitud registrada correctamente.');
    }

    public function show(SupportTicket $ticket): View
    {
        $this->authorize('view', $ticket);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(SupportTicket $ticket): View
    {
        $this->authorize('update', $ticket);

        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $this->authorize('update', $ticket);

        $ticket->update($this->validateTicket($request));

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy(SupportTicket $ticket): RedirectResponse
    {
        $this->authorize('delete', $ticket);

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Solicitud eliminada correctamente.');
    }

    /**
     * Reglas de validacion compartidas por store y update.
     *
     * @return array<string, mixed>
     */
    private function validateTicket(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', Rule::in(array_keys(SupportTicket::CATEGORIES))],
            'priority' => ['required', Rule::in(array_keys(SupportTicket::PRIORITIES))],
            'status' => ['nullable', Rule::in(array_keys(SupportTicket::STATUSES))],
        ]);
    }
}
