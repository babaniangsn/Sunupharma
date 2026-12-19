<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChariowTransaction;
use App\Models\Pharmacy;
use App\Models\Subscription;
use App\Models\SupportTicket;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $items = collect();

        ChariowTransaction::with('pharmacy')->whereIn('event_type', ['successful.sale', 'charge.success'])->latest()->limit(25)->get()->each(
            fn ($transaction) => $items->push((object) [
                'category' => 'Paiement reçu',
                'title' => 'Paiement Chariow confirmé',
                'message' => ($transaction->pharmacy?->nom ?? 'Pharmacie inconnue') . ' · ' . number_format((float) $transaction->montant_fcfa, 0, ',', ' ') . ' FCFA',
                'date' => $transaction->created_at,
                'icon' => 'wallet-cards',
                'url' => route('admin.transactions.index', ['search' => $transaction->chariow_reference]),
                'tone' => 'emerald',
            ])
        );

        Subscription::with(['pharmacy', 'plan'])->where('statut', 'expire')->latest('updated_at')->limit(25)->get()->each(
            fn ($subscription) => $items->push((object) [
                'category' => 'Abonnement expiré',
                'title' => 'Un abonnement a expiré',
                'message' => ($subscription->pharmacy?->nom ?? 'Pharmacie inconnue') . ' · ' . ($subscription->plan?->nom ?? 'Forfait'),
                'date' => $subscription->updated_at,
                'icon' => 'calendar-x-2',
                'url' => route('admin.subscriptions.index', ['pharmacy_id' => $subscription->pharmacy_id]),
                'tone' => 'amber',
            ])
        );

        Pharmacy::whereIn('statut', ['grace', 'suspendu'])->latest('updated_at')->limit(25)->get()->each(
            fn ($pharmacy) => $items->push((object) [
                'category' => $pharmacy->statut === 'suspendu' ? 'Pharmacie suspendue' : 'Pharmacie en difficulté',
                'title' => $pharmacy->statut === 'suspendu' ? 'Accès pharmacie suspendu' : 'Pharmacie en période de grâce',
                'message' => $pharmacy->nom . ' · ' . ($pharmacy->email ?? 'Aucun email'),
                'date' => $pharmacy->updated_at,
                'icon' => $pharmacy->statut === 'suspendu' ? 'ban' : 'triangle-alert',
                'url' => route('admin.pharmacies.show', $pharmacy),
                'tone' => 'rose',
            ])
        );

        SupportTicket::with('pharmacy')->whereIn('status', ['ouvert', 'en_cours'])->latest()->limit(25)->get()->each(
            fn ($ticket) => $items->push((object) [
                'category' => $ticket->type === 'reclamation' ? 'Réclamation' : 'Support',
                'title' => $ticket->subject,
                'message' => ($ticket->pharmacy?->nom ?? 'Pharmacie inconnue') . ' · Demande ' . ($ticket->status === 'ouvert' ? 'à traiter' : 'en cours'),
                'date' => $ticket->created_at,
                'icon' => $ticket->type === 'reclamation' ? 'message-square-warning' : 'headset',
                'url' => route($ticket->type === 'reclamation' ? 'admin.claims.index' : 'admin.support.index'),
                'tone' => 'indigo',
            ])
        );

        $items = $items->sortByDesc('date')->take(100)->values();

        return view('admin.notifications.index', ['notifications' => $items]);
    }
}
