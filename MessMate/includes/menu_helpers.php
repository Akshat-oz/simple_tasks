<?php
// Menu ke shared helpers: Home, Public Menu, Student Menu, Student Dashboard sab yahi use karte hain.

function fmt_time(string $t): string {
    return date('g:i A', strtotime($t));
}

function meal_icon(string $meal): string {
    return ['Breakfast' => 'bi-cup-hot', 'Lunch' => 'bi-sun', 'Dinner' => 'bi-moon-stars'][$meal] ?? 'bi-egg-fried';
}

// "Dal, Rice\nRoti" -> ['Dal','Rice','Roti']
function split_items(string $items): array {
    $parts = preg_split('/[\r\n,]+/', $items);
    return array_values(array_filter(array_map('trim', $parts), 'strlen'));
}

function get_menu_between(mysqli $conn, string $from, string $to): array {
    $stmt = $conn->prepare(
        "SELECT * FROM menu WHERE menu_date BETWEEN ? AND ?
         ORDER BY menu_date, FIELD(meal_type,'Breakfast','Lunch','Dinner')"
    );
    $stmt->bind_param('ss', $from, $to);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function render_today_cards(array $rows): void {
    if (!$rows) {
        echo '<div class="col-12"><div class="alert alert-light border mb-0">Today\'s menu has not been added yet.</div></div>';
        return;
    }
    foreach ($rows as $m): ?>
        <div class="col-md-4">
            <div class="card mm-meal-card h-100"><div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-0"><i class="bi <?= meal_icon($m['meal_type']) ?> text-accent me-2"></i><?= e($m['meal_type']) ?></h5>
                        <span class="mm-meal-time"><i class="bi bi-clock me-1"></i><?= e(fmt_time($m['start_time'])) ?> - <?= e(fmt_time($m['end_time'])) ?></span>
                    </div>
                    <?= badge($m['availability']) ?>
                </div>
                <ul>
                    <?php foreach (split_items($m['food_items']) as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div></div>
        </div>
    <?php endforeach;
}

// Is hafte (Monday se Sunday) ke tabs. Aaj ka tab apne aap khula rehta hai (PHP se, JS ki zarurat nahi).
function render_week_tabs(mysqli $conn): void {
    $monday = new DateTime('monday this week');
    $sunday = (clone $monday)->modify('+6 days');
    $rows = get_menu_between($conn, $monday->format('Y-m-d'), $sunday->format('Y-m-d'));
    $byDate = [];
    foreach ($rows as $r) { $byDate[$r['menu_date']][] = $r; }
    $todayKey = date('Y-m-d');
    ?>
    <ul class="nav nav-pills flex-nowrap overflow-auto pb-2 mb-3" role="tablist">
    <?php for ($i = 0; $i < 7; $i++):
        $d = (clone $monday)->modify("+$i days");
        $key = $d->format('Y-m-d'); $isToday = ($key === $todayKey); ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link<?= $isToday ? ' active' : '' ?>" id="day-<?= $i ?>" data-bs-toggle="pill"
                    data-bs-target="#pane-<?= $i ?>" type="button" role="tab"><?= e($d->format('l')) ?></button>
        </li>
    <?php endfor; ?>
    </ul>
    <div class="card"><div class="tab-content">
    <?php for ($i = 0; $i < 7; $i++):
        $d = (clone $monday)->modify("+$i days");
        $key = $d->format('Y-m-d'); $isToday = ($key === $todayKey); ?>
        <div class="tab-pane fade<?= $isToday ? ' show active' : '' ?>" id="pane-<?= $i ?>" role="tabpanel">
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Meal</th><th>Time</th><th>Food Items</th><th>Availability</th></tr></thead>
                <tbody>
                <?php if (empty($byDate[$key])): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4"><?= e($d->format('j M')) ?>: menu not added yet.</td></tr>
                <?php else: foreach ($byDate[$key] as $m): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($m['meal_type']) ?></td>
                        <td><?= e(fmt_time($m['start_time'])) ?> - <?= e(fmt_time($m['end_time'])) ?></td>
                        <td><?= e(implode(', ', split_items($m['food_items']))) ?></td>
                        <td><?= badge($m['availability']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table></div>
        </div>
    <?php endfor; ?>
    </div></div>
    <?php
}
