<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function index(Request $request): View
    {
        $pharmacyId = $this->pharmacyId($request);
        $tickets = SupportTicket::with('responder:id,name')
            ->where('pharmacy_id', $pharmacyId)
            ->latest()
            ->paginate(10);

        return view('pharmacie.support.index', compact('tickets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:support,reclamation'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $pharmacyId = $this->pharmacyId($request);
        $ticket = SupportTicket::create([
            ...$data,
            'pharmacy_id' => $pharmacyId,
            'user_id' => $request->user()->id,
        ]);

        $this->logOperation(
            $pharmacyId,
            $request->user()->id,
            $data['type'] === 'reclamation' ? 'reclamation_soumise' : 'demande_support_soumise',
            "Nouvelle demande : {$data['subject']}",
            ['ticket_id' => $ticket->id]
        );

        return redirect()->route('pharmacie.support.index')->with('success', 'Votre demande a été transmise à l’équipe SunuPharma.');
    }
}
