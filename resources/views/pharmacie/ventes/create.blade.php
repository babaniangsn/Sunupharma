@extends('layouts.app')
@section('title', 'Nouvelle vente')
@section('content')
<div class="max-w-6xl mx-auto space-y-7">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2 font-bold"><i data-lucide="layout-dashboard" class="w-4 h-4"></i><span>Espace pharmacie</span><i data-lucide="chevron-right" class="w-3 h-3"></i><a href="{{ route('pharmacie.ventes.index') }}" class="hover:text-emerald-600">Ventes</a><i data-lucide="chevron-right" class="w-3 h-3"></i><span class="text-emerald-600">Nouvelle vente</span></div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">Terminal de caisse</h1>
            <p class="mt-1 text-sm text-gray-500">Ajoutez plusieurs médicaments au panier et encaissez en une seule vente.</p>
        </div>
        <a href="{{ route('pharmacie.ventes.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50"><i data-lucide="history" class="h-4 w-4"></i>Historique des ventes</a>
    </div>

    <div class="flex items-start gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 p-4"><i data-lucide="shield-check" class="mt-0.5 h-5 w-5 text-emerald-700"></i><div><p class="text-sm font-extrabold text-emerald-900">Stock vérifié à l’encaissement</p><p class="mt-1 text-xs text-emerald-700">Prix et quantités sont recalculés côté serveur. Toutes les lignes partageront la même référence.</p></div></div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><p class="font-bold">La vente n’a pas été enregistrée :</p><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('pharmacie.ventes.store') }}" id="venteForm" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        @csrf
        <section class="space-y-5 lg:col-span-2">
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-5"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i data-lucide="pill" class="h-5 w-5"></i></span><div><h2 class="font-extrabold text-gray-900">Ajouter au panier</h2><p class="mt-1 text-xs text-gray-500">Choisissez le produit et sa quantité.</p></div></div>
                <div class="space-y-4 p-5">
                    <div><label for="medicamentPicker" class="mb-2 block text-xs font-bold uppercase text-gray-700">Médicament</label>
                        <select id="medicamentPicker" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                            <option value="">Sélectionner un médicament disponible</option>
                            @foreach ($medicaments as $med)
                                <option value="{{ $med->id }}" data-name="{{ $med->nom }}" data-price="{{ $med->prix_vente_fcfa }}" data-stock="{{ $med->quantite_stock }}">{{ $med->nom }} — {{ number_format($med->prix_vente_fcfa, 0, ',', ' ') }} FCFA (stock : {{ $med->quantite_stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row"><div class="w-full sm:max-w-xs"><label for="quantityPicker" class="mb-2 block text-xs font-bold uppercase text-gray-700">Quantité</label><input type="number" id="quantityPicker" min="1" value="1" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm font-bold focus:border-emerald-500"></div>
                        <button type="button" id="addToCart" class="mt-auto inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800"><i data-lucide="plus" class="h-4 w-4"></i>Ajouter au panier</button>
                    </div><p id="pickerError" class="hidden text-sm font-semibold text-red-600"></p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-5"><div><h2 class="font-extrabold text-gray-900">Panier</h2><p class="mt-1 text-xs text-gray-500">Une référence unique pour toutes les lignes.</p></div><span id="cartCount" class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">0 médicament</span></div>
                <div id="emptyCart" class="p-8 text-center text-sm text-gray-400">Votre panier est vide.</div><div id="cartRows" class="divide-y divide-gray-100"></div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"><label for="mode_paiement" class="mb-2 block text-xs font-bold uppercase text-gray-700">Mode de paiement</label><select name="mode_paiement" id="mode_paiement" required class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-emerald-500">
                <option value="especes" @selected(old('mode_paiement', 'especes') === 'especes')>Espèces</option><option value="wave" @selected(old('mode_paiement') === 'wave')>Wave Mobile Money</option><option value="orange_money" @selected(old('mode_paiement') === 'orange_money')>Orange Money</option><option value="carte" @selected(old('mode_paiement') === 'carte')>Carte bancaire</option>
            </select>@error('mode_paiement')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror</div>
        </section>

        <aside class="lg:col-span-1"><div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm lg:sticky lg:top-6">
            <div class="bg-[#0B281E] px-5 py-5 text-white"><div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15"><i data-lucide="receipt-text" class="h-5 w-5"></i></span><div><h2 class="font-extrabold">Récapitulatif</h2><p class="mt-1 text-xs text-emerald-100">Total de la commande</p></div></div></div>
            <div class="space-y-4 p-5"><p id="cartSummary" class="text-sm text-gray-600">Ajoutez des médicaments pour calculer le montant.</p>
                <div class="flex items-center justify-between border-t border-gray-100 pt-4"><span class="text-sm font-bold text-gray-600">Total général</span><span class="text-xl font-black text-emerald-700"><span id="grandTotal">0</span> FCFA</span></div>
                <button type="submit" id="submitSale" disabled class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-4 text-sm font-extrabold text-white hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-50"><i data-lucide="check-circle" class="h-5 w-5"></i>Valider la vente</button>
                <a href="{{ route('pharmacie.ventes.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gray-100 px-5 py-3 text-xs font-bold text-gray-600 hover:bg-gray-200"><i data-lucide="x-circle" class="h-4 w-4"></i>Annuler</a>
            </div>
        </div></aside>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const picker = document.getElementById('medicamentPicker');
    const qtyPicker = document.getElementById('quantityPicker');
    const rows = document.getElementById('cartRows');
    const cart = new Map();
    const money = n => new Intl.NumberFormat('fr-FR').format(n);
    const submit = document.getElementById('submitSale');

    function render() {
        rows.replaceChildren();
        let total = 0, units = 0, index = 0;
        for (const item of cart.values()) {
            total += item.price * item.quantity;
            units += item.quantity;
            const row = document.createElement('div');
            row.className = 'flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between';
            row.innerHTML = '<div class="min-w-0"><p class="item-name font-bold text-gray-800"></p><p class="mt-1 text-xs text-gray-500"></p><p class="mt-1 text-xs text-gray-400"></p></div><div class="flex items-center gap-2"><input type="number" min="1" max="' + item.stock + '" value="' + item.quantity + '" aria-label="Quantité" class="w-20 rounded-lg border border-gray-200 px-2 py-2 text-sm font-bold"><button type="button" class="remove rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-700">Retirer</button></div>';
            row.querySelector('.item-name').textContent = item.name;
            row.querySelectorAll('p')[1].textContent = money(item.price) + ' FCFA × ' + item.quantity + ' = ' + money(item.price * item.quantity) + ' FCFA';
            row.querySelectorAll('p')[2].textContent = 'Stock disponible : ' + item.stock;
            row.querySelector('input').addEventListener('change', e => {
                const q = Number(e.target.value);
                if (!Number.isInteger(q) || q < 1 || q > item.stock) { e.target.value = item.quantity; return; }
                item.quantity = q; render();
            });
            row.querySelector('.remove').addEventListener('click', () => { cart.delete(item.id); render(); });
            const id = document.createElement('input');
            id.type = 'hidden'; id.name = 'items[' + index + '][medicament_id]'; id.value = item.id;
            const qty = document.createElement('input');
            qty.type = 'hidden'; qty.name = 'items[' + index + '][quantite]'; qty.value = item.quantity;
            row.append(id, qty); rows.append(row); index++;
        }
        document.getElementById('emptyCart').classList.toggle('hidden', cart.size > 0);
        document.getElementById('grandTotal').textContent = money(total);
        document.getElementById('cartCount').textContent = cart.size + ' médicament(s) · ' + units + ' unité(s)';
        document.getElementById('cartSummary').textContent = cart.size ? cart.size + ' ligne(s), ' + units + ' unité(s) au total.' : 'Ajoutez des médicaments pour calculer le montant.';
        submit.disabled = cart.size === 0;
    }

    document.getElementById('addToCart').addEventListener('click', () => {
        const option = picker.options[picker.selectedIndex];
        const error = document.getElementById('pickerError');
        const id = picker.value, quantity = Number(qtyPicker.value);
        error.classList.add('hidden');
        if (!id || !Number.isInteger(quantity) || quantity < 1) {
            error.textContent = 'Choisissez un médicament et une quantité valide.';
            error.classList.remove('hidden'); return;
        }
        const stock = Number(option.dataset.stock), existing = cart.get(id);
        if ((existing ? existing.quantity : 0) + quantity > stock) {
            error.textContent = 'Stock insuffisant. Disponible : ' + stock + ' unité(s).';
            error.classList.remove('hidden'); return;
        }
        cart.set(id, { id, name: option.dataset.name, price: Number(option.dataset.price), stock,
            quantity: (existing ? existing.quantity : 0) + quantity });
        picker.value = ''; qtyPicker.value = '1'; render();
    });
    const previousItems = @json(old('items', []));
    previousItems.forEach(line => {
        const id = String(line.medicament_id || '');
        const option = Array.from(picker.options).find(candidate => candidate.value === id);
        const quantity = Number(line.quantite || 1);
        if (!option || !Number.isInteger(quantity) || quantity < 1) return;
        const stock = Number(option.dataset.stock);
        if (quantity > stock) return;
        cart.set(id, { id, name: option.dataset.name, price: Number(option.dataset.price), stock, quantity });
    });
    render();
});
</script>
@endsection