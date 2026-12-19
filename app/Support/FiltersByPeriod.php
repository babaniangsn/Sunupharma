<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait FiltersByPeriod
{
    protected function applyPeriodFilter(Builder $query, Request $request): Builder
    {
        $period = $request->query('periode');
        $date = (string) $request->query('date', '');

        if ($period === 'jour' && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parts)
            && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            return $query->whereDate('created_at', $date);
        }

        if ($period === 'mois' && preg_match('/^(\d{4})-(\d{2})$/', $date, $parts)
            && checkdate((int) $parts[2], 1, (int) $parts[1])) {
            return $query->whereYear('created_at', (int) $parts[1])
                ->whereMonth('created_at', (int) $parts[2]);
        }

        if ($period === 'annee' && preg_match('/^\d{4}$/', $date)) {
            return $query->whereYear('created_at', (int) $date);
        }

        return $query;
    }
}
