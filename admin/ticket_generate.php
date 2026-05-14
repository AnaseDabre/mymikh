<?php
require_once __DIR__ . '/../includes/config.php';

/**
 * Point d'intégration avec la génération RouterOS API existante MikHmon.
 * 1) Créer le ticket sur MikroTik et récupérer router_ticket_id + voucher_code.
 * 2) Enregistrer ici la traçabilité locale.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $routerTicketId = $_POST['router_ticket_id'];
    $voucherCode = $_POST['voucher_code'];
    $wifiProfile = $_POST['wifi_profile'];
    $price = (float)$_POST['price'];
    $saleType = $_POST['sale_type']; // direct | reseller
    $resellerId = $saleType === 'reseller' ? (int)$_POST['reseller_id'] : null;

    $stmt = $pdo->prepare('INSERT INTO wifi_tickets (router_ticket_id, voucher_code, wifi_profile, reseller_id, created_price, status) VALUES (:router_ticket_id,:voucher_code,:wifi_profile,:reseller_id,:created_price,"available")');
    $stmt->execute([
      'router_ticket_id' => $routerTicketId,
      'voucher_code' => $voucherCode,
      'wifi_profile' => $wifiProfile,
      'reseller_id' => $resellerId,
      'created_price' => $price,
    ]);
}

$resellers = $pdo->query('SELECT id, full_name FROM resellers WHERE active = 1 ORDER BY full_name ASC')->fetchAll();
?><!doctype html><html><head><meta charset="utf-8"><title>Génération tickets</title><link rel="stylesheet" href="/assets/css/premium-theme.css"></head>
<body><div class="content"><div class="card"><h2>Traçabilité ticket généré</h2><form method="post"><input name="router_ticket_id" placeholder="ID Ticket RouterOS" required><input name="voucher_code" placeholder="Code voucher" required><input name="wifi_profile" placeholder="Profil WiFi" required><input type="number" name="price" step="0.01" placeholder="Prix" required><select name="sale_type" id="saleType"><option value="direct">Vente directe</option><option value="reseller">Attribuer à un revendeur</option></select><select name="reseller_id"><option value="">-- Revendeur --</option><?php foreach($resellers as $r): ?><option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['full_name']) ?></option><?php endforeach; ?></select><button class="btn" type="submit">Enregistrer</button></form></div></div></body></html>
