<?php

namespace Tests\Feature;

use App\Models\Medicament;
use App\Models\Pharmacy;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PdfExportsSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_pdf_exports_return_valid_pdf_files(): void
    {
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin PDF',
            'email' => 'admin-pdf@example.test',
            'password' => Hash::make('test-only-password'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs(User::findOrFail($adminId));

        foreach ([
            'admin.exports.pharmacies',
            'admin.exports.subscriptions',
            'admin.exports.transactions',
            'admin.exports.activities',
        ] as $routeName) {
            $this->assertPdfResponse($this->get(route($routeName)), $routeName);
        }
    }

    public function test_all_pharmacy_pdf_exports_return_valid_pdf_files(): void
    {
        $pharmacyId = DB::table('pharmacies')->insertGetId([
            'nom' => 'Pharmacie PDF',
            'slug' => 'pharmacie-pdf-test',
            'adresse' => 'Dakar',
            'telephone' => '+221330000000',
            'email' => 'pharmacie-pdf@example.test',
            'statut' => 'actif',
            'trial_ends_at' => now()->addDays(14),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userId = DB::table('users')->insertGetId([
            'pharmacy_id' => $pharmacyId,
            'name' => 'Responsable PDF',
            'email' => 'responsable-pdf@example.test',
            'password' => Hash::make('test-only-password'),
            'role' => 'responsable',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $medicineId = DB::table('medicaments')->insertGetId([
            'pharmacy_id' => $pharmacyId,
            'nom' => 'Produit PDF',
            'prix_achat_fcfa' => 500,
            'prix_vente_fcfa' => 800,
            'quantite_stock' => 12,
            'seuil_alerte' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $saleId = DB::table('ventes')->insertGetId([
            'pharmacy_id' => $pharmacyId,
            'medicament_id' => $medicineId,
            'user_id' => $userId,
            'code_vente' => 'PDF-TEST-001',
            'quantite' => 1,
            'prix_unitaire_fcfa' => 800,
            'montant_total_fcfa' => 800,
            'mode_paiement' => 'especes',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs(User::findOrFail($userId));

        foreach ([
            'pharmacie.exports.sales',
            'pharmacie.exports.purchases',
            'pharmacie.exports.stock',
            'pharmacie.exports.activities',
            'pharmacie.exports.subscriptions',
        ] as $routeName) {
            $this->assertPdfResponse($this->get(route($routeName)), $routeName);
        }

        $this->assertPdfResponse(
            $this->get(route('pharmacie.ventes.receipt.pdf', Vente::findOrFail($saleId))),
            'pharmacie.ventes.receipt.pdf'
        );
    }

    private function assertPdfResponse($response, string $routeName): void
    {
        $response->assertOk();
        $this->assertSame(
            'application/pdf',
            explode(';', (string) $response->headers->get('content-type'))[0],
            $routeName . ' doit renvoyer le type application/pdf.'
        );
        $this->assertStringStartsWith(
            '%PDF-',
            (string) $response->getContent(),
            $routeName . ' doit commencer par une signature PDF valide.'
        );
    }
}