<?php

namespace App\Http\Controllers;

use App\Models\HistoriqueOperation;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function pharmacyId(Request $request): int
    {
        $user = $request->user();
        $id = $user?->isSuperAdmin()
            ? $request->session()->get('current_pharmacy_id')
            : $user?->pharmacy_id;

        abort_unless($id, 403, 'Aucune pharmacie sélectionnée pour cette opération.');

        return (int) $id;
    }

    protected function logOperation(int $pharmacyId, ?int $userId, string $type, string $description, array $data = []): void
    {
        HistoriqueOperation::create([
            'pharmacy_id' => $pharmacyId,
            'user_id' => $userId,
            'type_operation' => $type,
            'description' => $description,
            'donnees_brutes' => $data ?: null,
        ]);
    }
}
