@extends('layouts.app')

@section('title', 'Journal d’audit et historique')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- EN-TÊTE -->
{{-- EN-TÊTE DE LA PAGE --}}
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    

        {{-- TITRE --}}
        <div class="flex items-center gap-3">

            <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-violet-100 items-center justify-center shrink-0">
                <i data-lucide="history" class="w-6 h-6 text-violet-600"></i>
            </div>

            <div class="min-w-0">

                <h1 class="text-2xl md:text-3xl font-extrabold text-[#24213D] tracking-tight">
                    Journal d'audit
                </h1>

                <p class="text-sm text-black mt-1.5 leading-relaxed font-bold">
                    Consultez les opérations et les événements enregistrés dans votre pharmacie.
                </p>

            </div>

        </div>

    </div>


    

</div>


    <x-period-filter :action="route('pharmacie.historique.index')" />

    <div class="mb-4 flex justify-end">
        <x-pdf-export-button :href="route('pharmacie.exports.activities', request()->query())" />
    </div>

    <!-- BANDEAU INFORMATION -->
    <div class="bg-[#0B281E] rounded-2xl p-5 md:p-6 text-white relative overflow-hidden mb-4">

        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/5 rounded-full"></div>
        <div class="absolute right-20 -bottom-16 w-48 h-48 bg-emerald-400/10 rounded-full"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center gap-4">

            <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                <i data-lucide="activity" class="w-6 h-6 text-emerald-300"></i>
            </div>

            <div>
                <h2 class="font-extrabold text-lg">
                    Suivi des activités de votre pharmacie
                </h2>

                <p class="text-sm text-emerald-100/80 mt-1 max-w-2xl">
                    Retrouvez les traces des mouvements de stock, des achats, des ventes et des autres opérations enregistrées par le système.
                </p>
            </div>

        </div>

    </div>


    <!-- TABLEAU HISTORIQUE -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-4">

        <!-- EN-TÊTE TABLEAU -->
        <div class="px-5 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="history" class="w-5 h-5"></i>
                </div>

                <div>
                    <h2 class="font-extrabold text-gray-900">
                        Historique des opérations
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Liste chronologique des événements enregistrés.
                    </p>
                </div>

            </div>

            <div class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg">

                <i data-lucide="list" class="w-4 h-4 text-gray-400"></i>

                <span class="text-xs font-semibold text-gray-600">
                    {{ $historiques->total() }} opération(s)
                </span>

            </div>

        </div>


        <!-- TABLEAU -->
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider border-b border-gray-100">

                    <tr>
                        <th class="px-5 py-4 whitespace-nowrap">
                            Date et heure
                        </th>

                        <th class="px-5 py-4 whitespace-nowrap">
                            Type d'opération
                        </th>

                        <th class="px-5 py-4 min-w-[300px]">
                            Description de l'action
                        </th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($historiques as $hist)

                        <tr class="hover:bg-gray-50/70 transition">

                            <!-- DATE -->
                            <td class="px-5 py-4 whitespace-nowrap">

                                <div class="flex items-center gap-3">

                                    <div class="w-9 h-9 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center shrink-0">
                                        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                                    </div>

                                    <div>
                                        <p class="text-xs font-bold text-gray-800">
                                            {{ $hist->created_at->format('d/m/Y') }}
                                        </p>

                                        <p class="text-[11px] text-gray-400 font-mono mt-1">
                                            {{ $hist->created_at->format('H:i:s') }}
                                        </p>
                                    </div>

                                </div>

                            </td>


                            <!-- TYPE -->
                            <td class="px-5 py-4 whitespace-nowrap">

                                @php
                                    $type = strtolower($hist->type_operation ?? '');

                                    $badge = match (true) {
                                        str_contains($type, 'vente') => [
                                            'bg-blue-50 text-blue-700 border-blue-100',
                                            'shopping-cart'
                                        ],
                                        str_contains($type, 'achat') => [
                                            'bg-purple-50 text-purple-700 border-purple-100',
                                            'shopping-bag'
                                        ],
                                        str_contains($type, 'stock') => [
                                            'bg-amber-50 text-amber-700 border-amber-100',
                                            'package'
                                        ],
                                        str_contains($type, 'medicament') => [
                                            'bg-emerald-50 text-emerald-700 border-emerald-100',
                                            'pill'
                                        ],
                                        default => [
                                            'bg-slate-100 text-slate-700 border-slate-200',
                                            'activity'
                                        ],
                                    };
                                @endphp

                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-[10px] font-extrabold uppercase tracking-wide {{ $badge[0] }}">

                                    <i data-lucide="{{ $badge[1] }}" class="w-3.5 h-3.5"></i>

                                    {{ $hist->type_operation }}

                                </span>

                            </td>


                            <!-- DESCRIPTION -->
                            <td class="px-5 py-4">

                                <div class="flex items-start gap-2">

                                    <i data-lucide="file-text" class="w-4 h-4 text-gray-400 shrink-0 mt-0.5"></i>

                                    <p class="text-sm text-gray-700 font-medium leading-relaxed">
                                        {{ $hist->description }}
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3" class="px-5 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-4">
                                        <i data-lucide="history" class="w-8 h-8"></i>
                                    </div>

                                    <h3 class="text-sm font-extrabold text-gray-800">
                                        Aucun historique disponible
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-2 max-w-sm">
                                        Les opérations de votre pharmacie apparaîtront ici dès qu'elles seront enregistrées.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->
        @if ($historiques->hasPages())

            <div class="px-5 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <p class="text-xs text-gray-400">
                    Affichage de
                    <span class="font-bold text-gray-700">{{ $historiques->firstItem() ?? 0 }}</span>
                    à
                    <span class="font-bold text-gray-700">{{ $historiques->lastItem() ?? 0 }}</span>
                    sur
                    <span class="font-bold text-gray-700">{{ $historiques->total() }}</span>
                    opération(s).
                </p>

                <div>
                    {{ $historiques->links() }}
                </div>

            </div>

        @endif

    </div>


    <!-- NOTE DE SÉCURITÉ -->
    <div class="flex items-start gap-3 bg-blue-50 border border-blue-100 rounded-xl p-4">

        <i data-lucide="info" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5"></i>

        <p class="text-xs text-blue-800 leading-relaxed">
            <strong>Information :</strong> ce journal présente les opérations enregistrées dans le système.
            Pour garantir une traçabilité complète, les actions importantes doivent être enregistrées côté serveur avec leur date, leur auteur et les informations utiles.
        </p>

    </div>

</div>

@endsection
