@extends(Auth::user()->isSuperAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', 'Modifier le mot de passe')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <p class="text-sm font-semibold text-emerald-700">Sécurité du compte</p>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-800">Modifier le mot de passe</h1>
        <p class="mt-1 text-sm text-slate-500">Un code sera envoyé à {{ $user->email }} pour confirmer la modification.</p>
    </div>

    <form method="POST" action="{{ route('account.password.request') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        @method('PUT')
        <label class="block text-sm font-semibold text-slate-700">Mot de passe actuel
            <input type="password" name="current_password" required autocomplete="current-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500">
        </label>
        <label class="block text-sm font-semibold text-slate-700">Nouveau mot de passe
            <input type="password" name="password" required minlength="10" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500">
        </label>
        <label class="block text-sm font-semibold text-slate-700">Confirmer le nouveau mot de passe
            <input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500">
        </label>
        <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800">Envoyer le code de confirmation</button>
    </form>
</div>
@endsection
