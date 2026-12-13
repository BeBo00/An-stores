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

// --- جلب بيانات قسم المنتجات ---
$sql_products = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.user_id = ? ORDER BY p.id DESC";
$stmt_products = $conn->prepare($sql_products);
$stmt_products->bind_param("i", $user_id);
$stmt_products->execute();
$result_products = $stmt_products->get_result();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - <?= htmlspecialchars($username) ?></title>
    <link rel="stylesheet" href="welcome.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
   
</head>
<body>

<div class="container">
    <div class="page-header">
        <h1>لوحة تحكم: <?= htmlspecialchars($username) ?></h1>
        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
    </div>

    <div class="dashboard-section">
        <div class="section-header">
            <h2>📝 منتجاتي</h2>
            <div class="header-actions">
                <a href="manage_categories.php" class="manage-cat-btn">🗂️ إدارة الفئات</a>
                <a href="my_orders.php" class="view-orders-btn">📦 عرض الطلبات</a>
                <a href="add_product.php" class="add-product-btn">➕ إضافة منتج</a>
            </div>
        </div>
        
        <div class="products-grid">
            <?php if ($result_products->num_rows > 0): ?>
                <?php while ($row = $result_products->fetch_assoc()): ?>
                    <div class="product-card">
                        <h3><?= htmlspecialchars($row['name']) ?></h3>
                        <?php if (!empty($row['image'])): ?>
                            <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                        <?php endif; ?>
                        <p><?= htmlspecialchars($row['description']) ?></p>
                        <p class="price"><?= htmlspecialchars($row['price']) ?> جنيه</p>
                        <?php if (!empty($row['category_name'])): ?>
                            <span class="category"><?= htmlspecialchars($row['category_name']) ?></span>
                        <?php endif; ?>
                        <div class="product-actions">
                            <a href="edit_product.php?id=<?= $row['id'] ?>" class="edit-btn">✏️ تعديل</a>
                            <a href="delete_product.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑️ حذف</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>لم تقم بإضافة أي منتجات بعد. اضغط على "إضافة منتج جديد" للبدء.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
