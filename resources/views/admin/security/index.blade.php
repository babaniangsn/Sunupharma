@extends('layouts.admin')

@section('title', 'Sécurité')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div><p class="text-sm font-semibold text-emerald-700">Configuration</p><h1 class="mt-1 text-2xl font-extrabold text-slate-800">Sécurité du compte</h1><p class="mt-1 text-sm text-slate-500">Mettez à jour votre mot de passe et vérifiez la protection de connexion.</p></div>
    <div class="flex items-start gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-5"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700"><i data-lucide="shield-check" class="h-5 w-5"></i></span><div><p class="font-extrabold text-emerald-900">Code de vérification activé</p><p class="mt-1 text-sm text-emerald-800">La console exige déjà un code de vérification par courriel après connexion.</p></div></div>
    <form method="POST" action="{{ route('account.password.request') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf @method('PUT')
        <div><h2 class="font-extrabold text-slate-800">Changer le mot de passe</h2><p class="mt-1 text-sm text-slate-500">Utilisez au moins 10 caractères.</p></div>
        <label class="block text-sm font-semibold text-slate-700">Mot de passe actuel<input type="password" name="current_password" required autocomplete="current-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500"></label>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2"><label class="text-sm font-semibold text-slate-700">Nouveau mot de passe<input type="password" name="password" required minlength="10" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500"></label><label class="text-sm font-semibold text-slate-700">Confirmation<input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500"></label></div>
        <button class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"><i data-lucide="key-round" class="h-4 w-4"></i>Changer le mot de passe</button>
    </form>
</div>
@endsection
