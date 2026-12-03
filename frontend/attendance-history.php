<?php

declare(strict_types=1);

// Keep links to the original page working and carry over recognised filters.
$filters = array_intersect_key($_GET, array_flip(['date_from', 'date_to', 'employee', 'page']));
foreach (['from' => 'date_from', 'to' => 'date_to', 'search' => 'employee'] as $old => $current) {
    if (!isset($filters[$current]) && isset($_GET[$old]) && is_string($_GET[$old])) {
        $filters[$current] = $_GET[$old];
    }
}
$query = http_build_query(array_filter($filters, 'is_string'));
header('Location: pages/admin/history.php' . ($query === '' ? '' : '?' . $query), true, 302);
exit;
