# SunuPharma — Plateforme SaaS Multi-Tenant pour Pharmacies (Laravel 12)

SunuPharma est une application Web SaaS professionnelle conçue spécifiquement pour la numérisation et la gestion des pharmacies au Sénégal et en Afrique de l'Ouest.

## 🚀 Caractéristiques Clés
- **Framework** : Laravel 12.x avec PHP 8.2+
- **Frontend** : Livewire 3 + Tailwind CSS (Charte visuelle `#16834B` vert principal / `#26352C` vert foncé)
- **Multi-Tenancy Stricte** : Isolation complète des données par pharmacie via le middleware `EnsurePharmacyTenant`
- **Sécurité Authentification** : Vérification e-mail par **code à 6 chiffres** (durée de validité 10 min, limite à 5 tentatives, stockage hashé)
- **Gestion Monétaire** : Toutes les transactions (Achats, Ventes, Forfaits) sont traitées en **FCFA**
- **Paiements & Abonnements Chariow** : Intégration de la passerelle Chariow avec signature HMAC SHA-256 et vérification d'idempotence
- **Prévention Rupture & Stock Négatif** : Blocage automatique des ventes dépassant le stock disponible et calcul des alertes de réapprovisionnement

## 📦 Installation Rapide

```bash
# 1. Décompresser l'archive et installer les dépendances
composer install
npm install && npm run build

# 2. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 3. Exécuter les migrations et seeders
php artisan migrate --seed

# 4. Lancer le serveur local
php artisan serve
```

Compte Super Admin initial généré par le Seeder :
- **E-mail** : `admin@sunupharma.sn`
- **Mot de passe** : `Password123!`
