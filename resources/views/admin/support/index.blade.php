@extends('layouts.admin')

@section('title', $type === 'reclamation' ? 'Réclamations' : 'Support et assistance')

@section('content')
@php($isClaim = $type === 'reclamation')
<div class="space-y-6">
    <div>
        <p class="text-sm font-semibold text-emerald-700">Service client / {{ $isClaim ? 'Réclamations' : 'Support' }}</p>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-800">{{ $isClaim ? 'Réclamations' : 'Support et assistance' }}</h1>
        <p class="mt-1 text-sm text-slate-500">Consultez les demandes des pharmacies, répondez et suivez leur traitement.</p>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach([['Ouvertes', $openCount, 'amber'], ['En cours', $inProgressCount, 'indigo'], ['Résolues', $resolvedCount, 'emerald']] as [$label, $value, $tone])
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ number_format($value, 0, ',', ' ') }}</p></div>
        @endforeach
    </div>
    <form method="GET" class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row">
        <input name="search" value="{{ request('search') }}" placeholder="Sujet, message ou pharmacie..." class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500">
        <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm"><option value="">Tous les statuts</option><option value="ouvert" @selected(request('status') === 'ouvert')>Ouvert</option><option value="en_cours" @selected(request('status') === 'en_cours')>En cours</option><option value="resolu" @selected(request('status') === 'resolu')>Résolu</option></select>
        <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"><i data-lucide="search" class="h-4 w-4"></i>Filtrer</button>
    </form>
    <div class="space-y-4">
        @forelse($tickets as $ticket)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2"><h2 class="font-extrabold text-slate-800">{{ $ticket->subject }}</h2><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $ticket->status === 'resolu' ? 'bg-emerald-100 text-emerald-700' : ($ticket->status === 'en_cours' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700') }}">{{ ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu'][$ticket->status] }}</span></div>
                        <p class="mt-1 text-xs text-slate-500">{{ $ticket->pharmacy?->nom ?? 'Pharmacie supprimée' }} · {{ $ticket->user?->name ?? 'Utilisateur inconnu' }} · {{ $ticket->created_at?->format('d/m/Y H:i') }}</p>
                    </div>
                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">#{{ $ticket->id }}</span>
                </div>
                <p class="whitespace-pre-line py-4 text-sm leading-6 text-slate-700">{{ $ticket->message }}</p>
                <form method="POST" action="{{ route('admin.support-tickets.update', $ticket) }}" class="grid grid-cols-1 gap-3 border-t border-slate-100 pt-4 lg:grid-cols-[1fr_180px_auto]">
                    @csrf @method('PATCH')
                    <textarea name="admin_response" rows="2" placeholder="Réponse à la pharmacie..." class="rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500">{{ old('admin_response', $ticket->admin_response) }}</textarea>
                    <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm"><option value="ouvert" @selected($ticket->status === 'ouvert')>Ouvert</option><option value="en_cours" @selected($ticket->status === 'en_cours')>En cours</option><option value="resolu" @selected($ticket->status === 'resolu')>Résolu</option></select>
                    <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"><i data-lucide="send" class="h-4 w-4"></i>Enregistrer</button>
                </form>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-5 py-14 text-center shadow-sm"><i data-lucide="inbox" class="mx-auto h-8 w-8 text-slate-400"></i><p class="mt-3 font-bold text-slate-700">Aucune demande pour le moment</p><p class="mt-1 text-sm text-slate-500">Les demandes des pharmacies apparaîtront ici.</p></div>
        @endforelse
    </div>
    @if($tickets->hasPages())<div>{{ $tickets->links() }}</div>@endif
</div>
@endsection
