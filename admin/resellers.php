<?php
require_once __DIR__ . '/../includes/auth_reseller.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $token = generateResellerToken();
    $stmt = $pdo->prepare('INSERT INTO resellers (full_name, phone, email, commission_type, commission_value, token_hash) VALUES (:full_name,:phone,:email,:commission_type,:commission_value,:token_hash)');
    $stmt->execute([
      'full_name' => $_POST['full_name'],
      'phone' => $_POST['phone'] ?? null,
      'email' => $_POST['email'] ?? null,
      'commission_type' => $_POST['commission_type'] ?? 'fixed',
      'commission_value' => (float)($_POST['commission_value'] ?? 0),
      'token_hash' => hashResellerToken($token),
    ]);
    $privateLink = '/reseller/dashboard.php?token=' . $token;
}

if (($_GET['action'] ?? '') === 'toggle' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('UPDATE resellers SET active = IF(active=1,0,1) WHERE id = :id');
    $stmt->execute(['id' => (int)$_GET['id']]);
}

if (($_GET['action'] ?? '') === 'reset' && isset($_GET['id'])) {
    $newToken = generateResellerToken();
    $stmt = $pdo->prepare('UPDATE resellers SET token_hash = :token_hash WHERE id = :id');
    $stmt->execute(['token_hash' => hashResellerToken($newToken), 'id' => (int)$_GET['id']]);
    $privateLink = '/reseller/dashboard.php?token=' . $newToken;
}

$resellers = $pdo->query('SELECT * FROM resellers ORDER BY id DESC')->fetchAll();
?><!doctype html><html><head><meta charset="utf-8"><title>Admin Revendeurs</title><link rel="stylesheet" href="/assets/css/premium-theme.css"></head>
<body><div class="content"><div class="card"><h2>Créer un revendeur</h2><form method="post"><input type="hidden" name="action" value="create"><input name="full_name" placeholder="Nom" required><input name="phone" placeholder="Téléphone"><input name="email" placeholder="Email"><select name="commission_type"><option value="fixed">Fixe</option><option value="percent">%</option></select><input name="commission_value" type="number" step="0.01" value="0"><button class="btn" type="submit">Créer</button></form><?php if (!empty($privateLink)): ?><p>Lien privé: <?= htmlspecialchars($privateLink) ?></p><?php endif; ?></div><div class="card"><h2>Liste revendeurs</h2><table class="table"><thead><tr><th>Nom</th><th>Commission</th><th>Statut</th><th>Action</th></tr></thead><tbody><?php foreach($resellers as $r): ?><tr><td><?= htmlspecialchars($r['full_name']) ?></td><td><?= htmlspecialchars($r['commission_type']) ?> <?= htmlspecialchars($r['commission_value']) ?></td><td><?= $r['active'] ? '<span class="badge green">actif</span>' : '<span class="badge red">désactivé</span>' ?></td><td><a href="?action=toggle&id=<?= (int)$r['id'] ?>">Activer/Désactiver</a> | <a href="?action=reset&id=<?= (int)$r['id'] ?>">Reset lien</a></td></tr><?php endforeach; ?></tbody></table></div></div></body></html>
