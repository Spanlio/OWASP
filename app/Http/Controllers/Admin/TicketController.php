<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// All routes here are protected by the can:admin middleware (see routes/web.php).
// Least privilege: an admin can read tickets and change their status, not edit or delete them.
class TicketController extends Controller
{
    public function index(): View
    {
        return view('admin.index', ['tickets' => Ticket::with('user')->latest('id')->paginate(20)]);
    }

    public function show(Ticket $ticket): View
    {
        return view('admin.show', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(Status::class)]]);

        $ticket->status = Status::from($data['status']);
        $ticket->save();

        Log::channel('security')->info('Ticket status changed', [
            'admin_id' => $request->user()->id,
            'ticket_id' => $ticket->id,
            'status' => $ticket->status->value,
        ]);

        return back()->with('status', 'Statuss mainīts.');
    }
}
