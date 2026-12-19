<?php

namespace App\Services;

use App\Models\Pharmacy;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ChariowService
{
    public function createCheckoutLink(Pharmacy $pharmacy, Plan $plan, User $user, string $intervalle): string
    {
        $apiKey = (string) config('services.chariow.api_key', '');
        $productId = config("services.chariow.products.{$plan->slug}.{$intervalle}");

        if ($apiKey === '') {
            throw new RuntimeException('Le paiement Chariow n’est pas configuré : la clé API est absente.');
        }

        if (! is_string($productId) || trim($productId) === '') {
            throw new RuntimeException('Ce forfait n’est pas encore associé à un produit Chariow.');
        }

        $phone = preg_replace('/\D+/', '', (string) $pharmacy->telephone);
        if (str_starts_with($phone, '221') && strlen($phone) > 9) {
            $phone = substr($phone, 3);
        }
        if ($phone === '') {
            throw new RuntimeException('Ajoutez un numéro de téléphone valide au profil de la pharmacie avant le paiement.');
        }

        $name = preg_split('/\s+/', trim($user->name), 2) ?: [];
        $firstName = $name[0] ?? 'Responsable';
        $lastName = $name[1] ?? 'Pharmacie';
        $baseUrl = rtrim((string) config('services.chariow.base_url', 'https://api.chariow.com/v1'), '/');

        try {
            $productResponse = Http::acceptJson()
                ->withToken($apiKey)
                ->timeout(15)
                ->get($baseUrl . '/products/' . rawurlencode($productId));

            if (! $productResponse->successful()) {
                Log::warning('Impossible de vérifier le produit Chariow.', ['status' => $productResponse->status()]);
                throw new RuntimeException('Vérifiez que la clé API possède les droits products.read et que le produit existe.');
            }

            $product = $productResponse->json('data');
            $expectedAmount = (float) ($intervalle === 'annuel' ? $plan->prix_annuel_fcfa : $plan->prix_mensuel_fcfa);
            $productAmount = data_get($product, 'pricing.effective.value');
            $productCurrency = data_get($product, 'pricing.effective.currency');
            $productType = data_get($product, 'type');

            if (data_get($product, 'status') !== 'published'
                || data_get($product, 'is_free')
                || ! in_array($productType, ['downloadable', 'course', 'license', 'bundle'], true)
                || data_get($product, 'pricing.type') !== 'one_time'
                || $productCurrency !== 'XOF'
                || ! is_numeric($productAmount)
                || round((float) $productAmount, 2) !== round($expectedAmount, 2)) {
                throw new RuntimeException('Le produit Chariow doit être publié, à paiement unique, payable en XOF et avoir exactement le tarif affiché pour ce forfait.');
            }

            $checkoutPayload = [
                'product_id' => $productId,
                'email' => $user->email,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone' => [
                    'number' => $phone,
                    'country_code' => 'SN',
                ],
                'payment_currency' => 'XOF',
                'custom_metadata' => [
                    'pharmacy_id' => (string) $pharmacy->id,
                    'plan_id' => (string) $plan->id,
                    'intervalle' => $intervalle,
                ],
            ];

            $returnUrl = route('pharmacie.abonnement.index', ['paiement' => 'retour'], true);
            if (parse_url($returnUrl, PHP_URL_SCHEME) === 'https') {
                $checkoutPayload['redirect_url'] = $returnUrl;
            }

            $response = Http::acceptJson()
                ->asJson()
                ->withToken($apiKey)
                ->timeout(20)
                ->post($baseUrl . '/checkout', $checkoutPayload);
        } catch (RuntimeException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            Log::warning('Échec de connexion à l’API Checkout Chariow.', ['exception' => $exception::class]);
            throw new RuntimeException('Impossible de joindre Chariow. Réessayez dans quelques instants.');
        }

        if (! $response->successful()) {
            Log::warning('Chariow a refusé la création du paiement.', [
                'status' => $response->status(),
                'message' => $response->json('message'),
                'errors' => $response->json('errors'),
            ]);
            throw new RuntimeException('Chariow n’a pas pu créer le paiement. Vérifiez le produit, son prix et les droits de la clé API.');
        }

        $step = $response->json('data.step');
        $checkoutUrl = $response->json('data.payment.checkout_url');

        if ($step !== 'payment' || ! is_string($checkoutUrl) || ! filter_var($checkoutUrl, FILTER_VALIDATE_URL)) {
            Log::warning('Réponse Checkout Chariow sans URL de paiement attendue.', ['step' => $step]);
            throw new RuntimeException('Chariow n’a pas retourné de lien de paiement valide.');
        }

        return $checkoutUrl;
    }

    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        $secret = (string) config('services.chariow.pulse_secret', '');
        if ($secret === '' || ! str_starts_with($signature, 'sha256=')) {
            return false;
        }

        $expected = 'sha256=' . hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }
}
