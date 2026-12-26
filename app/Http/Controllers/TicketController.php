<?php

namespace App\Http\Controllers;

use App\Enums\Priority;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['q' => ['nullable', 'string', 'max:150']])['q'] ?? null;

        // The query starts from the signed-in user, so other users' tickets are never loaded.
        // The search text is sent as a bound parameter, never concatenated into SQL.
        $tickets = $request->user()->tickets()
            ->when($search, fn ($query) => $query->where('subject_search', 'like', '%'.mb_strtolower($search).'%'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('tickets.index', compact('tickets', 'search'));
    }

    public function create(Request $request): View
    {
        return view('tickets.form', ['ticket' => new Ticket(['email' => $request->user()->email, 'priority' => Priority::Medium])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticket = $request->user()->tickets()->create($this->validated($request));

        return redirect()->route('tickets.show', $ticket)->with('status', 'Pieteikums iesniegts.');
    }

    public function show(Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket): View
    {
        Gate::authorize('update', $ticket);

        return view('tickets.form', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('update', $ticket);
        $ticket->update($this->validated($request));

        return redirect()->route('tickets.show', $ticket)->with('status', 'Izmaiņas saglabātas.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        Gate::authorize('delete', $ticket);
        $ticket->delete();

        return redirect()->route('tickets.index')->with('status', 'Pieteikums izdzēsts.');
    }

    /** Server-side allow-list validation; only these fields reach the model. */
    private function validated(Request $request): array
    {
        return $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9 ]{8,20}$/'],
            'subject' => ['required', 'string', 'max:150'],
            'priority' => ['required', Rule::enum(Priority::class)],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'phone.regex' => 'Ievadi tālruņa numuru, piemēram, +371 20000000 (tikai cipari un atstarpes).',
        ]);
    }
}
