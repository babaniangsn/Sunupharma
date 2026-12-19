@extends('layouts.app')

@section('title', 'Support et réclamations')

@section('content')
@php($settings = \App\Models\PlatformSetting::whereIn('key', ['support_email', 'support_phone'])->pluck('value', 'key'))
<div class="mx-auto max-w-5xl space-y-6">
    <div><p class="text-sm font-semibold text-emerald-700">Assistance</p><h1 class="mt-1 text-2xl font-extrabold text-slate-800">Support et réclamations</h1><p class="mt-1 text-sm text-slate-500">Envoyez une demande à l’équipe SunuPharma et suivez sa résolution.</p></div>
    @if($settings->get('support_email') || $settings->get('support_phone'))
        <div class="rounded-2xl border border-indigo-100 bg-indigo-50 p-4 text-sm text-indigo-900"><strong>Contact direct</strong><span class="ml-2">{{ $settings->get('support_email') }} @if($settings->get('support_email') && $settings->get('support_phone')) · @endif {{ $settings->get('support_phone') }}</span></div>
    @endif
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-extrabold text-slate-800">Nouvelle demande</h2>
        <form method="POST" action="{{ route('pharmacie.support.store') }}" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="text-sm font-semibold text-slate-700">Type de demande<select name="type" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 font-normal"><option value="support" @selected(old('type') === 'support')>Support et assistance</option><option value="reclamation" @selected(old('type') === 'reclamation')>Réclamation</option></select></label>
                <label class="text-sm font-semibold text-slate-700">Sujet<input name="subject" value="{{ old('subject') }}" maxlength="180" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal" placeholder="Résumez votre demande"></label>
            </div>
            <label class="block text-sm font-semibold text-slate-700">Message<textarea name="message" rows="5" maxlength="5000" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal" placeholder="Décrivez le problème ou votre réclamation..."></textarea></label>
            <button class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"><i data-lucide="send" class="h-4 w-4"></i>Envoyer la demande</button>
        </form>
    </section>
    <section class="space-y-3">
        <h2 class="font-extrabold text-slate-800">Mes demandes</h2>
        @forelse($tickets as $ticket)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2"><div><span class="text-xs font-bold uppercase tracking-wide text-slate-400">{{ $ticket->type === 'reclamation' ? 'Réclamation' : 'Support' }}</span><h3 class="mt-1 font-bold text-slate-800">{{ $ticket->subject }}</h3></div><span class="rounded-full px-3 py-1 text-xs font-bold {{ $ticket->status === 'resolu' ? 'bg-emerald-100 text-emerald-700' : ($ticket->status === 'en_cours' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700') }}">{{ ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'resolu' => 'Résolu'][$ticket->status] }}</span></div>
                <p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $ticket->message }}</p>
                @if($ticket->admin_response)<div class="mt-4 rounded-xl bg-emerald-50 p-4"><p class="text-xs font-bold uppercase text-emerald-700">Réponse SunuPharma · {{ $ticket->responded_at?->format('d/m/Y H:i') }}</p><p class="mt-2 whitespace-pre-line text-sm text-emerald-950">{{ $ticket->admin_response }}</p></div>@endif
                <p class="mt-3 text-xs text-slate-400">Envoyée le {{ $ticket->created_at?->format('d/m/Y à H:i') }}</p>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Vous n’avez pas encore envoyé de demande.</div>
        @endforelse
        @if($tickets->hasPages())<div>{{ $tickets->links() }}</div>@endif
    </section>
</div>
@endsection
