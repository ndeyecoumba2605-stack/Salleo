# SALLEO — Réservation de salles de cours

*« Réserver une salle de cours, sans tourner en rond. »* — Projet UAM 2025-2026 (Laravel 13, Tailwind, Alpine.js).

## Installation

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate   # puis renseigner la base de données
php artisan migrate --seed                          # données de démonstration
npm run build                                       # (ou npm run dev)
php artisan serve
```

Planificateur (rappels, expiration des réservations) : `php artisan schedule:work`.
Tests : `php artisan test`.

## Comptes de démonstration (mot de passe : `password`)

| Rôle | E-mail |
|---|---|
| Administrateur | admin@salleo.test |
| Chef de département Informatique | chef.info@salleo.test |
| Chef de département Mathématiques | chef.math@salleo.test |
| Responsable de classe | responsable@salleo.test (L3 Info), moussa@salleo.test, fatou@salleo.test |

## Rôles et droits

| Fonctionnalité | Responsable | Chef de département | Admin |
|---|:--:|:--:|:--:|
| Rechercher / réserver une salle | ✅ | ✅ (confirmée sans validation) | — |
| Annuler sa réservation (délai respecté) | ✅ | ✅ | — |
| Valider / refuser des demandes | — | ✅ salles de **son** département | ✅ toutes (salles communes incluses) |
| Voir les réservations | les siennes | celles de **son** département | toutes |
| Annuler la réservation d'un autre (sans délai, avec e-mail) | — | ✅ son département | ✅ |
| Exporter les réservations en CSV | — | ✅ son département | ✅ |
| Statistiques | — | ✅ son département | ✅ globales |
| Voir les classes du département | — | ✅ | — |
| Gérer salles, départements, comptes | — | — | ✅ |

**Règle de validation** : le propriétaire de la salle décide. Une salle rattachée à un département est validée par son chef ;
une salle « commune » (sans département) est validée par l'administration. La règle est centralisée dans
`Reservation::scopeAValiderPar()`.

Les chefs de département ne s'inscrivent pas eux-mêmes : l'administrateur crée leur compte
(*Utilisateurs → Nouveau compte*), avec un seul chef par département.
