<?php
session_start();
include 'db.php'; // ملف الاتصال بقاعدة البيانات

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// جلب بيانات المنتج الحالي
$stmt_product = $conn->prepare("SELECT * FROM products WHERE id = ? AND user_id = ?");
$stmt_product->bind_param("ii", $product_id, $user_id);
$stmt_product->execute();
$result_product = $stmt_product->get_result();
$product = $result_product->fetch_assoc();

// إذا لم يتم العثور على المنتج أو لا يخص المستخدم الحالي
if (!$product) {
    echo "المنتج غير موجود أو ليس لديك صلاحية لتعديله.";
    exit;
}

// جلب الفئات الخاصة بهذا المستخدم فقط لعرضها في القائمة المنسدلة
$stmt_categories = $conn->prepare("SELECT id, name FROM categories WHERE user_id = ? ORDER BY name ASC");
$stmt_categories->bind_param("i", $user_id);
$stmt_categories->execute();
$categories_result = $stmt_categories->get_result();

// معالجة تحديث المنتج عند إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $current_image = $_POST['current_image']; // الصورة الحالية

    $imagePath = $current_image; // افتراض أن الصورة لن تتغير

    // معالجة رفع صورة جديدة إذا تم اختيارها
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
            // يمكنك حذف الصورة القديمة هنا إذا أردت
            // if ($current_image && file_exists($current_image)) { unlink($current_image); }
        }
    }

    // تحديث بيانات المنتج في قاعدة البيانات
    $sql = "UPDATE products SET name = ?, description = ?, price = ?, category_id = ?, image = ? WHERE id = ? AND user_id = ?";
    $stmt_update = $conn->prepare($sql);
    $stmt_update->bind_param("ssdisii", $name, $description, $price, $category_id, $imagePath, $product_id, $user_id);

    if ($stmt_update->execute()) {
        header("Location: welcome.php");
        exit;
    } else {
        echo "❌ حدث خطأ أثناء تحديث المنتج: " . $stmt_update->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج: <?= htmlspecialchars($product['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; direction: rtl; background-color: #f4f6f9; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1 ); }
        h1 { text-align: center; color: #0056b3; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; gap: 15px; }
        label { font-weight: bold; }
        input[type="text"], input[type="number"], textarea, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        textarea { min-height: 100px; }
        button { background: #007bff; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .back-link { display: block; text-align: center; margin-top: 15px; }
        .current-image { max-width: 150px; height: auto; display: block; margin-top: 10px; border: 1px solid #eee; }
    </style>
</head>
<body>
<div class="container">
    <h1>✏️ تعديل المنتج: <?= htmlspecialchars($product['name']) ?></h1>
    <form action="edit_product.php?id=<?= $product_id ?>" method="post" enctype="multipart/form-data">
        
        <label for="name">اسم المنتج:</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

        <!-- 🌟🌟 القائمة المنسدلة للفئات 🌟🌟 -->
        <label for="category_id">الفئة:</label>
        <select id="category_id" name="category_id">
            <option value="">-- بدون فئة --</option>
            <?php
            // إعادة المؤشر لبداية النتائج
            $categories_result->data_seek(0); 
            // المرور على الفئات وعرضها كخيارات
            while($cat = $categories_result->fetch_assoc()):
            ?>
                <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <small>ليس لديك الفئة المناسبة؟ <a href="manage_categories.php" target="_blank">أضف فئة جديدة</a>.</small>

        <label for="price">السعر (بالجنيه):</label>
        <input type="number" id="price" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

        <label for="description">الوصف:</label>
        <textarea id="description" name="description"><?= htmlspecialchars($product['description']) ?></textarea>

        <label for="image">صورة المنتج:</label>
        <?php if (!empty($product['image'])): ?>
            <p>الصورة الحالية:</p>
            <img src="<?= htmlspecialchars($product['image']) ?>" class="current-image" alt="صورة المنتج">
            <input type="hidden" name="current_image" value="<?= htmlspecialchars($product['image']) ?>">
        <?php endif; ?>
        <input type="file" id="image" name="image" accept="image/*">
        <small>اترك الحقل فارغاً للإبقاء على الصورة الحالية.</small>

        <button type="submit">تحديث المنتج</button>
        <a href="welcome.php" class="back-link">إلغاء والعودة</a>
    </form>
</div>
</body>
</html>
