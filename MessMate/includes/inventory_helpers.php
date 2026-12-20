<?php
// Inventory ke shared helpers (Inventory page, Stock Monitor, Dashboard, Reports).
//
// STOCK STATUS RULES (is order me check hote hain):
//   1. Expired      -> expiry date aaj se pehle ki hai
//   2. Out of Stock -> quantity 0 hai
//   3. Near Expiry  -> 7 din ke andar expire ho raha hai
//   4. Low Stock    -> quantity <= minimum stock
//   5. In Stock     -> baaki sab theek
// Status database me save NAHI hota, har baar yahin se nikalta hai.

const NEAR_EXPIRY_DAYS = 7;

function days_until(?string $date): ?int {
    if (!$date) return null;
    $today = new DateTime('today');
    $d = new DateTime($date);
    return (int)$today->diff($d)->format('%r%a');
}

function stock_status(array $item): string {
    $days = days_until($item['expiry_date'] ?? null);
    if ($days !== null && $days < 0) return 'Expired';
    if ((float)$item['quantity'] <= 0) return 'Out of Stock';
    if ($days !== null && $days <= NEAR_EXPIRY_DAYS) return 'Near Expiry';
    if ((float)$item['quantity'] <= (float)$item['min_stock']) return 'Low Stock';
    return 'In Stock';
}

function item_code($id): string {
    return 'INV-' . str_pad((string)(int)$id, 3, '0', STR_PAD_LEFT);
}

// "8" ya "2.50" jaisa sundar number
function fmt_qty($n): string {
    return rtrim(rtrim(number_format((float)$n, 2, '.', ''), '0'), '.');
}

function expiry_note(?string $date): string {
    $d = days_until($date);
    if ($d === null) return '';
    if ($d < 0) return 'Expired ' . abs($d) . ' day(s) ago';
    if ($d === 0) return 'Expires today';
    return 'Expires in ' . $d . ' day(s)';
}

// Saare items + status (sab jagah ek jaisa)
function get_inventory(mysqli $conn, string $where = '', string $types = '', array $params = []): array {
    $stmt = $conn->prepare('SELECT * FROM inventory' . $where . ' ORDER BY item_id');
    if ($params) { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    foreach ($rows as &$r) { $r['status'] = stock_status($r); }
    return $rows;
}

// Stock Monitor / Dashboard / Reports ki teen lists (ek item kai lists me aa sakta hai)
function monitor_lists(array $items): array {
    $low = $near = $expired = [];
    foreach ($items as $i) {
        $d = days_until($i['expiry_date'] ?? null);
        if ((float)$i['quantity'] <= (float)$i['min_stock']) { $low[] = $i; }
        if ($d !== null && $d >= 0 && $d <= NEAR_EXPIRY_DAYS) { $near[] = $i; }
        if ($d !== null && $d < 0) { $expired[] = $i; }
    }
    usort($low, fn($a, $b) => (float)$a['quantity'] <=> (float)$b['quantity']);
    usort($near, fn($a, $b) => days_until($a['expiry_date']) <=> days_until($b['expiry_date']));
    usort($expired, fn($a, $b) => days_until($a['expiry_date']) <=> days_until($b['expiry_date']));
    return [$low, $near, $expired];
}
