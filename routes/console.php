
<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('sunupharma:check-trials', function () {
    $this->info("Vérification des expirations d'essais et de grâce...");
})->purpose('Contrôler la validité des abonnements pharmacies');
