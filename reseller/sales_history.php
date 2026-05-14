<?php
require_once __DIR__ . '/../includes/reseller_service.php';
$reseller = requireReseller($pdo);
$stmt = $pdo->prepare("SELECT rs.sold_at, rs.amount, rs.commission_amount, rs.profit_amount, wt.voucher_code, wt.wifi_profile FROM reseller_sales rs JOIN wifi_tickets wt ON wt.id = rs.ticket_id WHERE rs.reseller_id = :id ORDER BY rs.sold_at DESC LIMIT 200");
$stmt->execute(['id' => (int)$reseller['id']]);
$rows = $stmt->fetchAll();
?><!doctype html><html><head><meta charset="utf-8"><title>Historique ventes</title><link rel="stylesheet" href="/assets/css/premium-theme.css"></head>
<body><div class="content"><div class="card"><h2>Historique des ventes</h2><table class="table"><thead><tr><th>Date</th><th>Ticket</th><th>Profil</th><th>Montant</th><th>Commission</th><th>Bénéfice</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= htmlspecialchars($r['sold_at']) ?></td><td><?= htmlspecialchars($r['voucher_code']) ?></td><td><?= htmlspecialchars($r['wifi_profile']) ?></td><td><?= number_format((float)$r['amount'],2) ?></td><td><?= number_format((float)$r['commission_amount'],2) ?></td><td><?= number_format((float)$r['profit_amount'],2) ?></td></tr><?php endforeach; ?></tbody></table></div></div></body></html>
