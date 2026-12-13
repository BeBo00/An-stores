<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

// معالجة إضافة فئة جديدة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    if (!empty($category_name)) {
        $stmt = $conn->prepare("INSERT INTO categories (user_id, name) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $category_name);
        if ($stmt->execute()) {
            $message = "✅ تم إضافة الفئة بنجاح!";
        } else {
            $message = "❌ حدث خطأ أثناء الإضافة.";
        }
    }
}

// معالجة حذف فئة
if (isset($_GET['delete_id'])) {
    $category_id_to_delete = $_GET['delete_id'];
    // التأكد من أن الفئة تابعة للمستخدم الحالي قبل الحذف
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $category_id_to_delete, $user_id);
    if ($stmt->execute()) {
        header("Location: manage_categories.php"); // إعادة تحميل لتحديث القائمة
        exit;
    }
}

// جلب الفئات الحالية للمستخدم
$categories_result = $conn->prepare("SELECT * FROM categories WHERE user_id = ?");
$categories_result->bind_param("i", $user_id);
$categories_result->execute();
$categories = $categories_result->get_result();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة الفئات</title>
    <link rel="stylesheet" href="manage_cat.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
   
</head>
<body>
<div class="container">
    <div class="section-header">
        <h1>🗂️ إدارة الفئات</h1>
        <a href="welcome.php" class="back-link">العودة للوحة التحكم</a>
    </div>

    <?php if ($message): ?>
        <p><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" action="manage_categories.php">
        <input type="text" name="category_name" placeholder="اسم الفئة الجديدة" required>
        <button type="submit" name="add_category">إضافة</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>اسم الفئة</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($categories->num_rows > 0): ?>
                <?php while($cat = $categories->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td>
                        <a href="?delete_id=<?= $cat['id'] ?>" class="delete-btn" onclick="return confirm('هل أنت متأكد؟ سيتم إزالة هذه الفئة من كل المنتجات المرتبطة بها.')">حذف</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="2">لم تقم بإضافة أي فئات بعد.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
