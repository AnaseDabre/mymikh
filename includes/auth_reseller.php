<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function generateResellerToken(): string
{
    return bin2hex(random_bytes(32));
}

function hashResellerToken(string $token): string
{
    return hash('sha256', $token);
}

function findResellerByToken(PDO $pdo, string $token): ?array
{
    $tokenHash = hashResellerToken($token);
    $stmt = $pdo->prepare('SELECT * FROM resellers WHERE token_hash = :token_hash AND active = 1 LIMIT 1');
    $stmt->execute(['token_hash' => $tokenHash]);
    $row = $stmt->fetch();

    return $row ?: null;
}

function requireReseller(PDO $pdo): array
{
    $token = $_GET['token'] ?? '';
    if ($token === '') {
        http_response_code(401);
        exit('Lien invalide: token manquant');
    }

    $reseller = findResellerByToken($pdo, $token);
    if ($reseller === null) {
        http_response_code(403);
        exit('Lien invalide ou désactivé');
    }

    return $reseller;
}
