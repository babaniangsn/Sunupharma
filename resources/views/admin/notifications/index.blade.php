@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm font-semibold text-emerald-700">Service client / Alertes</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-800">Notifications</h1>
        </div><span class="rounded-xl bg-indigo-50 px-4 py-2.5 text-xs font-bold text-indigo-700">{{ $notifications->count() }} alerte(s) récentes</span>
    </div>
    <div class="space-y-3">
        @forelse($notifications as $notification)
        @php($toneClass = match($notification->tone) { 'emerald' => 'bg-emerald-50 text-emerald-600', 'amber' => 'bg-amber-50 text-amber-600', 'rose' => 'bg-rose-50 text-rose-600', default => 'bg-indigo-50 text-indigo-600' })
        <a href="{{ $notification->url }}" class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $toneClass }}"><i data-lucide="{{ $notification->icon }}" class="h-5 w-5"></i></span>
            <span class="min-w-0 flex-1"><span class="flex flex-wrap items-center gap-2"><strong class="text-sm text-slate-800">{{ $notification->title }}</strong><span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500">{{ $notification->category }}</span></span><span class="mt-1 block text-sm text-slate-600">{{ $notification->message }}</span><span class="mt-2 block text-xs text-slate-400">{{ $notification->date?->format('d/m/Y H:i') ?? 'Date inconnue' }}</span></span>
            <i data-lucide="arrow-up-right" class="mt-1 h-4 w-4 shrink-0 text-slate-400"></i>
        </a>
        @empty
        <div class="rounded-2xl border border-slate-200 bg-white p-14 text-center shadow-sm"><i data-lucide="bell-off" class="mx-auto h-8 w-8 text-slate-400"></i>
            <p class="mt-3 font-bold text-slate-700">Aucune alerte à afficher</p>
            <p class="mt-1 text-sm text-slate-500">Les événements importants de la plateforme apparaîtront ici.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection