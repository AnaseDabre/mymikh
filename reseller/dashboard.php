<?php
require_once __DIR__ . '/../includes/reseller_service.php';
$reseller = requireReseller($pdo);
$stats = getResellerStats($pdo, (int) $reseller['id']);
?><!doctype html>
<html><head><meta charset="utf-8"><title>Dashboard Revendeur</title><link rel="stylesheet" href="/assets/css/premium-theme.css"></head>
<body>
<div class="layout">
  <aside class="sidebar"><h3>Espace Revendeur</h3><p><?= htmlspecialchars($reseller['full_name']) ?></p></aside>
  <main class="content">
    <div class="grid">
      <div class="card"><div>Tickets disponibles</div><h2><?= $stats['available_tickets'] ?></h2></div>
      <div class="card"><div>Tickets vendus</div><h2><?= $stats['sold_tickets'] ?></h2></div>
      <div class="card"><div>Ventes aujourd'hui</div><h2><?= number_format($stats['today_amount'],2) ?></h2></div>
      <div class="card"><div>Ventes ce mois</div><h2><?= number_format($stats['month_amount'],2) ?></h2></div>
    </div>
    <div class="card"><h3>Commission totale</h3><p><?= number_format($stats['commission'],2) ?></p><h3>Bénéfice total</h3><p><?= number_format($stats['profit'],2) ?></p></div>
  </main>
</div>
</body></html>
