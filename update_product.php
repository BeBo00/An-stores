<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// التحقق من وجود ID المنتج
if (!isset($_GET['id'])) {
    die("لم يتم تحديد المنتج");
}

$product_id = $_GET['id'];

// جلب بيانات المنتج للتعديل
$sql = "SELECT * FROM products WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $product_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("المنتج غير موجود أو ليس لك الصلاحية لتعديله");
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج</title>
</head>
<body>
    <h1>تعديل المنتج</h1>
    <form action="update_product.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">

        <label>اسم المنتج:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required><br><br>

        <label>الوصف:</label><br>
        <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea><br><br>

        <label>السعر:</label><br>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required><br><br>

        <label>الصورة الحالية:</label><br>
        <?php if (!empty($product['image'])): ?>
            <img src="<?= $product['image'] ?>" width="150"><br>
        <?php endif; ?>
        <input type="file" name="image"><br><br>

        <button type="submit">💾 حفظ التعديلات</button>
    </form>
</body>
</html>
