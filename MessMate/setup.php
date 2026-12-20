<?php
// ONE-TIME SETUP: browser me ek baar kholo:  http://localhost/<folder>/setup.php
// Ye banata hai:
//   - Admin account   -> ID: admin       Password: Admin@123
//   - Demo student    -> ID: 2512105201  Password: Student@123
//   - Is hafte ka menu, inventory ke 10 items, kuch feedback aur complaints (sirf jab tables khali ho)
// Kaam hone ke baad is file ko DELETE kar do.

// Sirf apne computer (localhost) se chalega, internet se nahi.
$remote = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($remote, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    die('setup.php sirf localhost se chal sakta hai.');
}

require_once 'config/db.php';

$log = [];

function has_rows(mysqli $c, string $table): bool {
    return (int)$c->query("SELECT COUNT(*) FROM `$table`")->fetch_row()[0] > 0;
}

// ---------- Users ----------
$users = [
    ['Admin', 'admin', 'admin@messmate.com', null, null, null, 'Admin@123', 'admin'],
    ['Rahul Sharma', '2512105201', 'rahul@example.com', '9876543210', 'Boys Hostel A', '204', 'Student@123', 'student'],
];
foreach ($users as [$name, $sid, $email, $phone, $hostel, $room, $pass, $role]) {
    $stmt = $conn->prepare('SELECT id FROM users WHERE student_id = ?');
    $stmt->bind_param('s', $sid);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) { $log[] = "$sid pehle se hai."; continue; }
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $ins = $conn->prepare('INSERT INTO users (name, student_id, email, phone, hostel, room, password, role) VALUES (?,?,?,?,?,?,?,?)');
    $ins->bind_param('ssssssss', $name, $sid, $email, $phone, $hostel, $room, $hash, $role);
    $ins->execute();
    $log[] = "$role account bana: $sid / $pass";
}
// Admin ka password hamesha Admin@123 par reset + account Active (admin login na ho raha ho to setup.php dobara kholo)
$ah = password_hash('Admin@123', PASSWORD_DEFAULT);
$ru = $conn->prepare("UPDATE users SET password = ?, status = 'Active', role = 'admin' WHERE student_id = 'admin'");
$ru->bind_param('s', $ah);
$ru->execute();
$log[] = 'Admin password reset: admin / Admin@123';
$conn->query('DELETE FROM login_attempts');   // login lock hata do (table na ho to ignore)
$studentId = (int)$conn->query("SELECT id FROM users WHERE student_id = '2512105201'")->fetch_row()[0];

// ---------- Authorized list (sirf inhi ID se register ho sakta hai) ----------
$conn->query("CREATE TABLE IF NOT EXISTS hostel_students (
  id INT AUTO_INCREMENT PRIMARY KEY, student_id VARCHAR(30) NOT NULL UNIQUE, name VARCHAR(100) NOT NULL,
  phone VARCHAR(15) NOT NULL, hostel VARCHAR(50) NOT NULL, room VARCHAR(20) NOT NULL,
  status ENUM('Allowed','Blocked') NOT NULL DEFAULT 'Allowed', user_id INT DEFAULT NULL,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL)");
$conn->query("INSERT IGNORE INTO hostel_students (student_id, name, phone, hostel, room, user_id)
              SELECT student_id, name, COALESCE(phone,''), COALESCE(hostel,''), COALESCE(room,''), id FROM users WHERE role='student'");
$conn->query("INSERT IGNORE INTO hostel_students (student_id, name, phone, hostel, room) VALUES
  ('2512105202','Aman Verma','9876501234','Boys Hostel A','112'),
  ('2512105203','Priya Singh','9811122233','Girls Hostel','305')");
$log[] = 'Authorized list ready (test: ID 2512105202 + phone 9876501234 se register ho sakta hai).';

// ---------- Menu (Monday se Sunday, is hafte) ----------
if (!has_rows($conn, 'menu')) {
    $week = [
        ['Poha, Jalebi, Tea', 'Rajma, Rice, Roti, Salad', 'Aloo Gobhi, Dal, Roti, Rice'],
        ['Idli, Sambar, Chutney, Tea', 'Chole, Jeera Rice, Roti', 'Mix Veg, Dal Fry, Roti, Rice'],
        ['Bread Omelette / Sandwich, Tea', 'Dal Makhani, Rice, Roti, Salad', 'Kadhai Paneer, Roti, Rice'],
        ['Upma, Banana, Tea', 'Kadhi Pakoda, Rice, Roti', 'Egg Curry / Soya Chaap, Roti, Rice'],
        ['Aloo Paratha, Curd and Pickle, Banana, Tea / Milk', 'Dal Tadka, Jeera Rice, Roti, Mix Veg and Salad', 'Paneer Butter Masala, Roti and Rice, Dal Fry, Kheer'],
        ['Puri, Aloo Sabzi, Tea', 'Veg Pulao, Raita, Papad', 'Dal Fry, Mix Veg, Roti, Gulab Jamun'],
        ['Chole Bhature, Lassi', 'Special Thali (Dal, Sabzi, Rice, Roti, Sweet)', 'Veg Biryani, Raita, Ice Cream'],
    ];
    $times = [['07:30', '09:00'], ['12:30', '14:00'], ['19:30', '21:00']];
    $meals = ['Breakfast', 'Lunch', 'Dinner'];
    $monday = new DateTime('monday this week');
    $ins = $conn->prepare('INSERT INTO menu (menu_date, meal_type, food_items, start_time, end_time) VALUES (?,?,?,?,?)');
    foreach ($week as $i => $day) {
        $date = (clone $monday)->modify("+$i days")->format('Y-m-d');
        foreach ($meals as $m => $meal) {
            $ins->bind_param('sssss', $date, $meal, $day[$m], $times[$m][0], $times[$m][1]);
            $ins->execute();
        }
    }
    $log[] = 'Is hafte ka menu add hua (21 rows).';
}

// ---------- Inventory (dates aaj ke hisaab se, taaki har status dikhe) ----------
if (!has_rows($conn, 'inventory')) {
    $d = fn(int $n) => (new DateTime('today'))->modify(($n >= 0 ? '+' : '') . $n . ' days')->format('Y-m-d');
    $items = [
        ['Basmati Rice', 'Grains', 8, 'kg', 'Sharma Traders', $d(-30), $d(200), 20],
        ['Toor Dal', 'Pulses', 40, 'kg', 'Gupta Wholesale', $d(-20), $d(180), 15],
        ['Milk', 'Dairy', 25, 'L', 'Local Dairy', $d(-1), $d(2), 10],
        ['Paneer', 'Dairy', 12, 'kg', 'Local Dairy', $d(-2), $d(3), 5],
        ['Vegetables', 'Vegetables', 30, 'kg', 'Mandi Supplier', $d(-5), $d(-1), 10],
        ['Cooking Oil', 'Oils', 5, 'L', 'Sharma Traders', $d(-25), $d(120), 10],
        ['Salt', 'Spices', 0, 'kg', 'Gupta Wholesale', $d(-60), null, 5],
        ['Turmeric Powder', 'Spices', 6, 'kg', 'Gupta Wholesale', $d(-15), $d(300), 3],
        ['Wheat Flour', 'Grains', 80, 'kg', 'Sharma Traders', $d(-10), $d(90), 30],
        ['Tea Leaves', 'Grocery', 15, 'kg', 'Gupta Wholesale', $d(-12), $d(150), 5],
    ];
    $ins = $conn->prepare('INSERT INTO inventory (item_name, category, quantity, unit, supplier, purchase_date, expiry_date, min_stock) VALUES (?,?,?,?,?,?,?,?)');
    foreach ($items as $it) {
        $ins->bind_param('ssdssssd', $it[0], $it[1], $it[2], $it[3], $it[4], $it[5], $it[6], $it[7]);
        $ins->execute();
    }
    $log[] = 'Inventory ke 10 sample items add hue.';
}

// ---------- Feedback ----------
if (!has_rows($conn, 'feedback')) {
    $fb = [
        ['Dinner', 0, 4, 4, 5, 4, 4, 'Paneer was good but the roti was a bit hard.'],
        ['Lunch', 0, 3, 3, 4, 4, 3, 'Dal was too salty today.'],
        ['Breakfast', -1, 5, 5, 5, 4, 5, 'Poha was fresh and hot.'],
        ['Dinner', -2, 2, 3, 3, 3, 2, 'Food was cold when served.'],
    ];
    $ins = $conn->prepare('INSERT INTO feedback (student_id, meal_type, feedback_date, taste, quality, hygiene, quantity, rating, comment) VALUES (?,?,?,?,?,?,?,?,?)');
    foreach ($fb as $f) {
        $date = (new DateTime('today'))->modify(($f[1] >= 0 ? '+' : '') . $f[1] . ' days')->format('Y-m-d');
        $ins->bind_param('issiiiiis', $studentId, $f[0], $date, $f[2], $f[3], $f[4], $f[5], $f[6], $f[7]);
        $ins->execute();
    }
    $log[] = 'Sample feedback add hui.';
}

// ---------- Complaints ----------
if (!has_rows($conn, 'complaints')) {
    $cp = [
        ['Food Temperature', 'Lunch', 'Rice and dal were cold when served.', 'Pending', null],
        ['Hygiene', 'Dinner', 'Plates were not clean at dinner.', 'In Progress', 'We have informed the kitchen staff.'],
        ['Quantity', 'Breakfast', 'Not enough poha for everyone.', 'Resolved', 'Extra quantity is now prepared daily.'],
    ];
    $ins = $conn->prepare('INSERT INTO complaints (student_id, complaint_category, meal_type, complaint_date, description, status, admin_response) VALUES (?,?,?,CURDATE(),?,?,?)');
    foreach ($cp as $c) {
        $ins->bind_param('isssss', $studentId, $c[0], $c[1], $c[2], $c[3], $c[4]);
        $ins->execute();
    }
    $log[] = 'Sample complaints add hui.';
}

echo '<pre style="font-family:Poppins,Arial;font-size:16px;line-height:1.7">';
foreach ($log as $l) { echo '- ' . htmlspecialchars($l) . "\n"; }
// Kaam ho gaya, setup.php apne aap ko delete karne ki koshish karta hai
$selfDeleted = @unlink(__FILE__);
echo "\n" . ($selfDeleted
    ? '<b>setup.php apne aap delete ho gaya.</b>'
    : '<b>Ab setup.php ko khud delete kar do.</b>');
echo "\nLogin: <a href=\"pages/login.php\">pages/login.php</a>";
echo '</pre>';
