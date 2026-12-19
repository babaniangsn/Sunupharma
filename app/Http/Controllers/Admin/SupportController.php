<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function index(Request $request, string $type): View
    {
        abort_unless(in_array($type, ['support', 'reclamation'], true), 404);

        $query = SupportTicket::with(['pharmacy:id,nom,email', 'user:id,name,email', 'responder:id,name'])
            ->where('type', $type);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('pharmacy', fn ($pharmacyQuery) => $pharmacyQuery->where('nom', 'like', "%{$search}%"));
            });
        }

        return view('admin.support.index', [
            'tickets' => $query->latest()->paginate(15)->withQueryString(),
            'type' => $type,
            'openCount' => SupportTicket::where('type', $type)->where('status', 'ouvert')->count(),
            'inProgressCount' => SupportTicket::where('type', $type)->where('status', 'en_cours')->count(),
            'resolvedCount' => SupportTicket::where('type', $type)->where('status', 'resolu')->count(),
        ]);
    }

    public function update(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:ouvert,en_cours,resolu'],
            'admin_response' => ['nullable', 'string', 'max:5000'],
        ]);

        $ticket->update([
            ...$data,
            'responded_by' => $request->user()->id,
            'responded_at' => $data['admin_response'] ? now() : $ticket->responded_at,
            'resolved_at' => $data['status'] === 'resolu' ? ($ticket->resolved_at ?? now()) : null,
        ]);

        $this->logOperation(
            $ticket->pharmacy_id,
            $request->user()->id,
            $ticket->type === 'reclamation' ? 'reclamation_traitee' : 'support_mis_a_jour',
            "Demande « {$ticket->subject} » mise à jour par l’administration.",
            ['ticket_id' => $ticket->id, 'statut' => $data['status']]
        );

        return back()->with('success', 'La demande a été mise à jour.');
    }
}
