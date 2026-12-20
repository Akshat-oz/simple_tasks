<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_once '../includes/menu_helpers.php';
require_role('student');

$todayMenu = get_menu_between($conn, date('Y-m-d'), date('Y-m-d'));

layout_top('student', "Today's Menu", "Today's Menu", 'menu');
?>
            <h2 class="mb-1">Today's Menu</h2>
            <p class="text-muted mb-4"><i class="bi bi-calendar3 me-1"></i><?= e(date('l, j F Y')) ?></p>

            <div class="row g-3 mb-5"><?php render_today_cards($todayMenu); ?></div>

            <h4 class="mb-1">This Week's Menu</h4>
            <p class="text-muted mb-3">Pick a day to see its meals.</p>
            <?php render_week_tabs($conn); ?>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="feedback.php" class="btn btn-primary"><i class="bi bi-chat-dots me-2"></i>Give Feedback</a>
                <a href="complaints.php" class="btn btn-outline-primary"><i class="bi bi-exclamation-triangle me-2"></i>Report a Problem</a>
            </div>
<?php layout_bottom(); ?>
