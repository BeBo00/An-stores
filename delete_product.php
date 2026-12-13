<?php
session_start();
include 'db.php';

// لو مش عامل تسجيل دخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// لازم يكون في ID للمنتج
if (!isset($_GET['id'])) {
    die("لم يتم تحديد المنتج");
}

$product_id = intval($_GET['id']);

// نتحقق إن المنتج موجود وتابع للمستخدم
$sql = "SELECT * FROM products WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $product_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("⚠️ المنتج غير موجود أو مش تبعك");
}

$product = $result->fetch_assoc();

// لو فيه صورة نحذفها كمان من السيرفر
if (!empty($product['image']) && file_exists($product['image'])) {
    unlink($product['image']);
}

// نحذف المنتج من الداتا
$sql = "DELETE FROM products WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $product_id, $user_id);

if ($stmt->execute()) {
    header("Location: welcome.php"); // يرجع لصفحة المنتجات
    exit;
} else {
    echo "❌ حصل خطأ أثناء الحذف";
}
?>
