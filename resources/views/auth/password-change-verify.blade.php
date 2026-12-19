@extends(Auth::user()->isSuperAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', 'Confirmer le changement de mot de passe')

@section('content')
<div class="mx-auto max-w-xl space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <div>
        <p class="text-sm font-semibold text-emerald-700">Vérification par courriel</p>
        <h1 class="mt-1 text-2xl font-extrabold text-slate-800">Confirmer le changement</h1>
        <p class="mt-2 text-sm text-slate-600">Saisissez le code à six chiffres envoyé à l’adresse {{ Auth::user()->email }}. Il expire dans 10 minutes.</p>
    </div>
    <form method="POST" action="{{ route('account.password.confirm') }}" class="space-y-4">
        @csrf
        <label class="block text-sm font-semibold text-slate-700">Code de vérification
            <input name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-center text-2xl font-extrabold tracking-[.5em] outline-none focus:border-emerald-500" placeholder="000000">
        </label>
        @error('code')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        <button type="submit" class="w-full rounded-xl bg-emerald-700 px-5 py-3 font-bold text-white hover:bg-emerald-800">Confirmer et modifier le mot de passe</button>
    </form>
    <form method="POST" action="{{ route('account.password.resend') }}">@csrf
        <button type="submit" class="text-sm font-bold text-emerald-700 hover:text-emerald-800">Renvoyer le code</button>
    </form>
</div>
@endsection
