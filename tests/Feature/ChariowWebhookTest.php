<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Pharmacy;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ChariowWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_webhook_creates_subscription_and_transaction(): void
    {
        $plan = Plan::create([
            'nom' => 'Pro',
            'slug' => 'pro',
            'prix_mensuel_fcfa' => 10000,
            'prix_annuel_fcfa' => 100000,
        ]);

        $pharmacy = Pharmacy::create([
            'nom' => 'Pharmacie Test',
            'slug' => 'pharmacie-test',
            'adresse' => 'Dakar',
            'telephone' => '770000000',
            'email' => 'test@pharmacie.sn',
        ]);

        $payload = [
            'event_id' => 'evt_123456789',
            'event_type' => 'charge.success',
            'data' => [
                'reference' => 'CHARIOW-998877',
                'amount' => 10000,
                'metadata' => [
                    'pharmacy_id' => $pharmacy->id,
                    'plan_id' => $plan->id,
                    'intervalle' => 'mensuel',
                ]
            ]
        ];

        $response = $this->postJson('/api/webhooks/chariow', $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('chariow_transactions', ['event_id' => 'evt_123456789']);
        $this->assertDatabaseHas('subscriptions', ['pharmacy_id' => $pharmacy->id, 'statut' => 'actif']);
    }
}
