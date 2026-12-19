@extends('layouts.admin')

@section('title', 'Profil administrateur')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div><p class="text-sm font-semibold text-emerald-700">Configuration / Profil</p><h1 class="mt-1 text-2xl font-extrabold text-slate-800">Profil administrateur</h1><p class="mt-1 text-sm text-slate-500">Gérez les informations de votre compte super administrateur.</p></div>
    <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf @method('PUT')
        <label class="block text-sm font-semibold text-slate-700">Nom complet<input name="name" value="{{ old('name', $admin->name) }}" required maxlength="255" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500"></label>
        <label class="block text-sm font-semibold text-slate-700">Adresse électronique<input type="email" name="email" value="{{ old('email', $admin->email) }}" required maxlength="255" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500"></label>
        <div class="flex flex-wrap items-center gap-3"><button class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"><i data-lucide="save" class="h-4 w-4"></i>Enregistrer le profil</button><a href="{{ route('admin.security.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-indigo-900">Paramètres de sécurité</a></div>
    </form>
</div>
@endsection
