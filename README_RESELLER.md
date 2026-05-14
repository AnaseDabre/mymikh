# Module Revendeurs pour MikHmon

Ce dépôt contient une implémentation prête à intégrer d'un module **revendeurs de tickets WiFi** pour MikHmon.

## Fonctionnalités

- Lien privé unique par revendeur basé sur token.
- Vérification du token sur chaque page revendeur.
- Désactivation/réinitialisation du lien revendeur par l'admin.
- Affectation des tickets à un revendeur au moment de la génération.
- Historique et statistiques de ventes par revendeur.
- Thème premium noir/doré responsive.
- Compatible avec la logique RouterOS API (création ticket MikroTik + traçabilité locale SQL).

## Arborescence

- `database/reseller_module.sql` : schéma SQL du module.
- `reseller/login.php` : portail revendeur.
- `reseller/dashboard.php` : tableau de bord revendeur (token requis).
- `reseller/sales_history.php` : historique des ventes revendeur.
- `admin/resellers.php` : gestion des revendeurs côté admin.
- `admin/ticket_generate.php` : génération ticket + attribution.
- `includes/` : configuration, auth, services SQL.
- `assets/css/premium-theme.css` : thème noir/doré.

## Intégration RouterOS API

1. Créer le ticket côté MikroTik via la méthode existante MikHmon.
2. Après succès, enregistrer en local le ticket dans `wifi_tickets` avec:
   - `router_ticket_id`
   - `reseller_id` (optionnel si vente directe)
   - `status = available`
3. Lors d'une vente, mettre à jour:
   - `status = sold`
   - `sold_at`, `sold_price`, `sold_by_reseller_id`
4. Lors de la connexion effective ou expiration, synchroniser `status` (`used`/`expired`).

## Sécurité

- Tokens aléatoires 256-bit stockés en hash SHA-256 (`token_hash`).
- Les liens contiennent le token clair, mais la base ne stocke que le hash.
- Vérification stricte `active = 1` + token valide sur chaque page.
- Toutes les requêtes revendeur filtrent sur `reseller_id`.

## Exemple de lien privé

`/reseller/dashboard.php?token=TOKEN_UNIQUE`

