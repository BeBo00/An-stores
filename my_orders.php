<?php
session_start();
include 'db.php'; // ملف الاتصال بقاعدة البيانات

// التحقق من أن المستخدم مسجل دخوله
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

// الحصول على بيانات المستخدم
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// --- جلب بيانات قسم الطلبات ---
$sql_orders = "SELECT * FROM voda_payments WHERE seller_id = ? ORDER BY id DESC";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->bind_param("i", $user_id);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>طلباتي الواردة - <?= htmlspecialchars($username) ?></title>
    <link rel="stylesheet" href="myorders.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
      
    </style>
</head>
<body>

<div class="container">
    <div class="section-header">
        <h1>📦 الطلبات الواردة</h1>
        <a href="welcome.php" class="back-link">العودة للوحة التحكم</a>
    </div>
    <div class="orders-table-container">
        <table>
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>اسم العميل</th>
                    <th>كود التحويل</th>
                    <th>الأصناف المطلوبة</th>
                    <th>الإجمالي</th>
                    <th>تاريخ الطلب</th>
                    <th>العنوان</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_orders->num_rows > 0): ?>
                    <?php while ($order = $result_orders->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['order_id']) ?></td>
                            <td><?= htmlspecialchars($order['name']) ?></td>
                            <td><?= htmlspecialchars($order['transaction_code']) ?></td>
                            <td>
   <?= nl2br(str_replace(",", "\n", htmlspecialchars($order['items']))) ?>
</td>
                            <td><?= htmlspecialchars(number_format($order['total'], 2)) ?> ج.م</td>
                            <td><?= htmlspecialchars(date("Y-m-d H:i", strtotime($order['created_at']))) ?></td>
                            <td><?= htmlspecialchars($order['address']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">لا توجد طلبات واردة حالياً.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
