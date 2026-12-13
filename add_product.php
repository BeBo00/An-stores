<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
$user_id = $_SESSION['user_id'];

// جلب فئات هذا المستخدم فقط
$stmt = $conn->prepare("SELECT id, name FROM categories WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$categories = $stmt->get_result();

// معالجة إضافة المنتج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    // الحصول على category_id من النموذج
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;

    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $imagePath = $target_file;
        }
    }

    // تعديل جملة الإدخال لتشمل category_id
    $sql = "INSERT INTO products (user_id, name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    // لاحظ تغيير "issds" إلى "issdis"
    $stmt->bind_param("issdis", $user_id, $name, $desc, $price, $category_id, $imagePath);

    if ($stmt->execute()) {
        header("Location: welcome.php");
    } else {
        echo "❌ Error adding product!";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>إضافة منتج</title>
  <link rel="stylesheet" href="product.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
  
</head>
<body>



<div class="navbar">
    <div class="hamburger" id="hamburger">☰</div>
    <h2>ADD PRODUCT</h2>
    <a href="index.html"><img src="logo.png" alt="logo"></a>
    
    <nav class="links" id="navLinks">
      
      <a href="welcome.php" class="go-welcome-btn">Control Panel</a>
      <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
    </nav>
  </div>




  
  




  <h1>إضافة منتج جديد</h1>
  <form action="add_product.php" method="post" enctype="multipart/form-data">
    <label>اسم المنتج:</label>  

    <input type="text" name="name" required>  
  


    <!-- القائمة المنسدلة الجديدة للفئات -->
    <label>الفئة:</label>  

    <select name="category_id">
        <option value="">-- بدون فئة --</option>
        <?php while($cat = $categories->fetch_assoc()): ?>
            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
        <?php endwhile; ?>
    </select>  
  


    <label>صورة المنتج:</label>  

    <input type="file" name="image" accept="image/*" required onchange="previewImage(event)">
<br>
<img id="imagePreview" src="" alt="معاينة الصورة" style="max-width: 200px; display: none; border: 1px solid #ccc; border-radius: 6px; padding: 5px;">

  


    <label>السعر:</label>  

    <input type="number" step="0.01" name="price" required>  
  


    <label>الوصف:</label>  

    <textarea name="description"></textarea>  
  


    <button type="submit">إضافة</button>
  </form>
   <script src="add.js"></script>
</body>
</html>

