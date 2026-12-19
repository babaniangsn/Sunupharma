@extends('layouts.admin')

@section('title', 'Paramètres de la plateforme')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div><p class="text-sm font-semibold text-emerald-700">Configuration</p><h1 class="mt-1 text-2xl font-extrabold text-slate-800">Paramètres de la plateforme</h1><p class="mt-1 text-sm text-slate-500">Configurez l’identité, le contact support et les règles d’essai de SunuPharma.</p></div>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf @method('PUT')
        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-extrabold text-slate-800">Informations générales</h2>
            <label class="block text-sm font-semibold text-slate-700">Nom de la plateforme<input name="platform_name" value="{{ old('platform_name', $settings['platform_name']) }}" required maxlength="100" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500"></label>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="text-sm font-semibold text-slate-700">Adresse électronique du support<input type="email" name="support_email" value="{{ old('support_email', $settings['support_email']) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500" placeholder="support@exemple.sn"></label>
                <label class="text-sm font-semibold text-slate-700">Téléphone du support<input name="support_phone" value="{{ old('support_phone', $settings['support_phone']) }}" maxlength="40" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500" placeholder="+221 ..."></label>
            </div>
        </section>
        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-extrabold text-slate-800">Essai et disponibilité</h2>
            <label class="block max-w-sm text-sm font-semibold text-slate-700">Durée d’essai par défaut (jours)<input type="number" name="default_trial_days" min="0" max="365" required value="{{ old('default_trial_days', $settings['default_trial_days']) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 font-normal outline-none focus:border-emerald-500"><span class="mt-1 block text-xs font-normal text-slate-500">S’applique aux nouvelles pharmacies qui s’inscrivent.</span></label>
            <label class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4"><input type="checkbox" name="maintenance_mode" value="1" @checked(old('maintenance_mode', $settings['maintenance_mode']) === '1') class="mt-1 h-4 w-4 rounded border-amber-400 text-amber-600"><span><span class="block text-sm font-bold text-amber-900">Activer le mode maintenance</span><span class="mt-1 block text-xs text-amber-800">Bloque l’accès des pharmacies. L’administration reste accessible.</span></span></label>
        </section>
        <button class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"><i data-lucide="save" class="h-4 w-4"></i>Enregistrer les paramètres</button>
    </form>
</div>
@endsection
