<?php

declare(strict_types=1);

require_once __DIR__ . '/auth_reseller.php';

function getResellerStats(PDO $pdo, int $resellerId): array
{
    $stats = [];

    $q1 = $pdo->prepare("SELECT COUNT(*) FROM wifi_tickets WHERE reseller_id = :id AND status = 'available'");
    $q1->execute(['id' => $resellerId]);
    $stats['available_tickets'] = (int) $q1->fetchColumn();

    $q2 = $pdo->prepare("SELECT COUNT(*) FROM wifi_tickets WHERE sold_by_reseller_id = :id AND status IN ('sold','used','expired')");
    $q2->execute(['id' => $resellerId]);
    $stats['sold_tickets'] = (int) $q2->fetchColumn();

    $q3 = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM reseller_sales WHERE reseller_id = :id AND DATE(sold_at) = CURRENT_DATE");
    $q3->execute(['id' => $resellerId]);
    $stats['today_amount'] = (float) $q3->fetchColumn();

    $q4 = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM reseller_sales WHERE reseller_id = :id AND YEAR(sold_at)=YEAR(CURRENT_DATE) AND MONTH(sold_at)=MONTH(CURRENT_DATE)");
    $q4->execute(['id' => $resellerId]);
    $stats['month_amount'] = (float) $q4->fetchColumn();

    $q5 = $pdo->prepare("SELECT COALESCE(SUM(commission_amount),0), COALESCE(SUM(profit_amount),0) FROM reseller_sales WHERE reseller_id = :id");
    $q5->execute(['id' => $resellerId]);
    [$commission, $profit] = $q5->fetch(PDO::FETCH_NUM);
    $stats['commission'] = (float) $commission;
    $stats['profit'] = (float) $profit;

    return $stats;
}
