<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChariowTransaction;
use App\Models\HistoriqueOperation;
use App\Models\Pharmacy;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\ChariowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChariowWebhookController extends Controller
{
    public function handleWebhook(Request $request, ChariowService $chariow): JsonResponse
    {
        $rawPayload = $request->getContent();
        $signature = (string) $request->header('X-Chariow-Signature', '');

        if (! $chariow->verifyWebhookSignature($rawPayload, $signature)) {
            return response()->json(['message' => 'Signature invalide.'], 401);
        }

        $payload = json_decode($rawPayload, true);
        if (! is_array($payload)) {
            return response()->json(['message' => 'Corps JSON invalide.'], 400);
        }

        $eventType = (string) $request->header('X-Pulse-Event', data_get($payload, 'event', ''));
        if ($eventType !== 'successful.sale' || array_key_exists('note', $payload)) {
            return response()->json(['received' => true, 'ignored' => true], 200);
        }

        $deliveryId = (string) $request->header('X-Pulse-Delivery-Id', '');
        $saleId = (string) data_get($payload, 'sale.id', '');
        $metadata = data_get($payload, 'sale.custom_metadata', []);
        $pharmacyId = filter_var(data_get($metadata, 'pharmacy_id'), FILTER_VALIDATE_INT);
        $planId = filter_var(data_get($metadata, 'plan_id'), FILTER_VALIDATE_INT);
        $intervalle = data_get($metadata, 'intervalle');

        if ($deliveryId === '' || $saleId === '' || ! $pharmacyId || ! $planId || ! in_array($intervalle, ['mensuel', 'annuel'], true)) {
            return $this->invalidWebhook('La vente Chariow ne contient pas les références SunuPharma attendues.');
        }

        $pharmacy = Pharmacy::find($pharmacyId);
        $plan = Plan::find($planId);
        if (! $pharmacy || ! $plan) {
            return $this->invalidWebhook('La pharmacie ou le forfait de cette vente est introuvable.');
        }

        $configuredProductId = config("services.chariow.products.{$plan->slug}.{$intervalle}");
        if (! $configuredProductId || data_get($payload, 'product.id') !== $configuredProductId) {
            return $this->invalidWebhook('Le produit Chariow ne correspond pas au forfait commandé.');
        }

        if (data_get($payload, 'sale.status') !== 'completed') {
            return $this->invalidWebhook('La vente Chariow n’est pas marquée comme terminée.');
        }

        $currency = data_get($payload, 'sale.amount.currency');
        $amount = data_get($payload, 'sale.amount.value');
        $expectedAmount = (float) ($intervalle === 'annuel' ? $plan->prix_annuel_fcfa : $plan->prix_mensuel_fcfa);
        if ($currency !== 'XOF' || ! is_numeric($amount) || round((float) $amount, 2) !== round($expectedAmount, 2)) {
            return $this->invalidWebhook('La devise ou le montant de la vente Chariow ne correspond pas au forfait.');
        }

        $result = DB::transaction(function () use ($deliveryId, $saleId, $eventType, $payload, $pharmacy, $plan, $intervalle, $amount) {
            $lockedPharmacy = Pharmacy::whereKey($pharmacy->id)->lockForUpdate()->firstOrFail();
            $transaction = ChariowTransaction::firstOrCreate(
                ['event_id' => $deliveryId],
                [
                    'pharmacy_id' => $pharmacy->id,
                    'chariow_reference' => $saleId,
                    'event_type' => $eventType,
                    'montant_fcfa' => $amount,
                    'payload_brut' => $payload,
                ]
            );

            $subscriptionExists = Subscription::where('reference_chariow', $saleId)->exists();
            if ($transaction->wasRecentlyCreated && ! $subscriptionExists) {
                $startsAt = now();
                $subscription = Subscription::create([
                    'pharmacy_id' => $pharmacy->id,
                    'plan_id' => $plan->id,
                    'reference_chariow' => $saleId,
                    'intervalle' => $intervalle,
                    'statut' => 'actif',
                    'starts_at' => $startsAt,
                    'ends_at' => $intervalle === 'annuel' ? $startsAt->copy()->addYear() : $startsAt->copy()->addMonth(),
                ]);
                $lockedPharmacy->update(['statut' => 'actif', 'grace_ends_at' => null]);

                HistoriqueOperation::create([
                    'pharmacy_id' => $pharmacy->id,
                    'user_id' => null,
                    'type_operation' => 'abonnement_active',
                    'description' => "Abonnement {$plan->nom} activé après confirmation du paiement Chariow.",
                    'donnees_brutes' => [
                        'subscription_id' => $subscription->id,
                        'plan_id' => $plan->id,
                        'intervalle' => $intervalle,
                        'reference_chariow' => $saleId,
                    ],
                ]);
            }

            return ['duplicate' => ! $transaction->wasRecentlyCreated || $subscriptionExists];
        });

        return response()->json(['received' => true, ...$result], 200);
    }

    private function invalidWebhook(string $message): JsonResponse
    {
        return response()->json(['message' => $message, 'errors' => ['webhook' => [$message]]], 422);
    }
}
