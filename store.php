<?php
include 'db.php'; // ملف الاتصال بقاعدة البيانات

// التحقق من وجود user_id في الرابط
if (!isset($_GET['user_id'])) {
    die("لم يتم تحديد متجر لعرض منتجاته.");
}
$user_id = intval($_GET['user_id']);

// جلب اسم التاجر (اختياري، إذا كان لديك جدول للمستخدمين)
 $stmt_user = $conn->prepare("SELECT username FROM users WHERE id = ?");
 $stmt_user->bind_param("i", $user_id);
 $stmt_user->execute();
 $user_data = $stmt_user->get_result()->fetch_assoc();
 $store_name = $user_data ? htmlspecialchars($user_data['username']) . "'s Store" : "المتجر";
// جلب منتجات هذا التاجر
$stmt_products = $conn->prepare("SELECT * FROM products WHERE user_id = ?");
$stmt_products->bind_param("i", $user_id);
$stmt_products->execute();
$products_result = $stmt_products->get_result();

// جلب فئات هذا التاجر فقط لعرضها كأزرار فلترة
$stmt_categories = $conn->prepare("SELECT id, name FROM categories WHERE user_id = ? ORDER BY name ASC");
$stmt_categories->bind_param("i", $user_id);
$stmt_categories->execute();
$categories_result = $stmt_categories->get_result();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title><?= $store_name ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="store.css"> 
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
  
    <div class="hamburger" id="hamburger">☰</div>
            <a href="cart.html"><i class="fa fa-shopping-cart"></i><span id="cart-count">0</span></a>

    <a href="index.html"><img src="logo.png" alt="logo"></a>

    <nav class="links" id="navLinks">
      <form action="login.php" method="POST">
       <!-- <button id="myButton">Home</button>-->
        <input type="email" name="email" placeholder="Email" autocomplete="on" required>
        <input type="password" name="password" placeholder="Password" required>
        <button id="sign-btn" type="submit">Login</button>
        <!--<button id="myButton">sign-up</button> -->
      </form>
    </nav>
  </div>
<div class="storename">
<h1><?= $store_name ?></h1>
  </div>
  <!-- أزرار الفلترة الجديدة -->
  <div class="filter-buttons">
    <button class="filter-btn active" data-filter="all">الكل</button>
    <?php while ($cat = $categories_result->fetch_assoc()): ?>
        <button class="filter-btn" data-filter="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></button>
    <?php endwhile; ?>
  </div>

  <div class="items">
    <?php if ($products_result->num_rows > 0): ?>
        <?php while ($row = $products_result->fetch_assoc()): ?>
           <!-- أضفنا data-category للفلترة -->
           <div class="product-card" data-seller-id="<?= htmlspecialchars($row['user_id']) ?>" data-category="<?= htmlspecialchars($row['category_id'] ?? 'none') ?>">
               <h3 class="product-name"> <?= htmlspecialchars($row['name']) ?></h3>
               <p>Description: <?= htmlspecialchars($row['description']) ?></p>
               <p class="product-price">Price: <?= htmlspecialchars($row['price']) ?> LE</p>
               <?php if (!empty($row['image'])): ?>
                   <img src="<?= htmlspecialchars($row['image']) ?>" class="product-image" alt="<?= htmlspecialchars($row['name']) ?>">
                   <div class="qty-wrapper" style="display:inline-flex; align-items:center; gap:10px; padding:5px;">
                       <button class="qty-btn minus" style="...">-</button>
                       <span class="quantity-display" style="font-weight:bold;">1</span>
                       <button class="qty-btn plus" style="...">+</button>
                   </div>
               <?php endif; ?>
               <button class="add-to-cart">أضف إلى السلة</button>
           </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align: center; width: 100%;">لا توجد منتجات في هذا المتجر حالياً.</p>
    <?php endif; ?>
  </div>

  <script src="store.js">
  </script>
</body>
</html>
