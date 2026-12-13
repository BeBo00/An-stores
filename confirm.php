
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="confirm.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>

<body>
  <div class="navbar">
    <div class="hamburger" id="hamburger">☰</div>
    <div class="shop">
      <a href="cart.html"><i class="fa fa-shopping-cart"></i></a>
    </div>
    <a href="index.html"><img src="logo.png" alt="logo"></a>
    <nav class="links" id="navLinks">
      <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" autocomplete="on" required>
        <input type="password" name="password" placeholder="Password" required>
        <button id="sign-btn" type="submit">Login</button>
        <button id="home" onclick="window.location.href='index.html'">Home</button>
      </form>
    </nav>
  </div>
  
  <div class="paid">
    <?php
    // ✅ الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "u934254776_abanoub";      
$password = "Mariamhebamama55";          
$dbname = "u934254776_form";            

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");

    // ✅ استقبال البيانات
    $orderId     = $_POST['order_id'] ?? null;
    $name        = $_POST['name'] ?? null;
    $transactionCode = $_POST['transaction_code'] ?? null;
    $cartItems   = $_POST['items'] ?? null;
    $total       = $_POST['total'] ?? null;
    $address     = $_POST['address'] ?? null; // 🆕 استقبال العنوان

    // ✅ فك JSON
    $decodedItems = json_decode($cartItems, true);

    if (is_array($decodedItems)) {
        $ordersBySeller = [];
        foreach ($decodedItems as $item) {
            if (!isset($item['sellerId'])) {
                die("خطأ: أحد المنتجات لا يحتوي على هوية البائع. يرجى مسح السلة والمحاولة مرة أخرى.");
            }
            $sellerId = $item['sellerId'];
            if (!isset($ordersBySeller[$sellerId])) {
                $ordersBySeller[$sellerId] = [
                    'items' => [],
                    'total' => 0,
                ];
            }
            $price = (float)preg_replace('/[^0-9.]/', '', $item['price']);
            $quantity = (int)($item['quantity'] ?? 1);
            $ordersBySeller[$sellerId]['items'][] = $item;
            $ordersBySeller[$sellerId]['total'] += $price * $quantity;
        }

        // ✅ إدخال البيانات في قاعدة البيانات
        foreach ($ordersBySeller as $sellerId => $orderData) {
            $formatted = [];
            foreach ($orderData['items'] as $item) {
                $price = preg_replace('/[^0-9.]/', '', $item['price']);
                $quantity = $item['quantity'] ?? 1;
                $formatted[] = $item['name'] . " (" . $quantity . " × " . $price . " LE)";
            }
            $itemsText = implode(", ", $formatted);
            $sellerTotal = $orderData['total'];

            $sql = "INSERT INTO voda_payments (order_id, seller_id, name, transaction_code, items, total, address)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                die("خطأ في تجهيز الاستعلام: " . $conn->error);
            }

            $stmt->bind_param("sisssds", $orderId, $sellerId, $name, $transactionCode, $itemsText, $sellerTotal, $address);

            if (!$stmt->execute()) {
                echo "❌ خطأ في تسجيل الطلب للبائع " . $sellerId . ": " . $stmt->error;
            }
        }

        // ✅ رسالة نجاح للعميل
      //  echo "<h2>✅ تم تسجيل عملية الدفع بنجاح ✅</h2>";
     //   echo "<p>رقم الطلب: <b>$orderId</b></p>";
       // echo "<p>اسم العميل: <b>$name</b></p>";
     //   echo "<p>العنوان: <b>$address</b></p>"; 
      //  echo "<p>رقم التحويل: <b>$transactionCode</b></p>";
      //  echo "<b><p>الأصناف:</p></b><ul>";
      //  foreach ($decodedItems as $item) {
     //       echo "<li>" . $item['name'] . " × " . $item['quantity'] . " (" . $item['price'] . ")</li>";
     //   }
      //  echo "</ul>";
      //  echo "<p>Total: <b>$total LE</b></p>";
      //  echo "<p>سيتم مراجعة العملية والتواصل معك قريبًا</p>";

    //} else {
       // echo "❌ خطأ: لا توجد بيانات أصناف صالحة.";
  //  }






    
    $conn->close();
    ?>
  </div>

 <?php
  echo "<h2 style='text-align:center;'>✅ تم تسجيل عملية الدفع بنجاح ✅</h2>";

// جدول بيانات الطلب الأساسية
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; margin: 20px auto; text-align: center; width: 90%; font-family: Arial; table-layout: fixed; word-wrap: break-word;'>";
echo "<tr style='background: #f2f2f2; font-weight: bold;'>
        <td>رقم الطلب</td>
        <td>اسم العميل</td>
        <td>العنوان</td>
        <td>رقم التحويل</td>
        <td>الإجمالي</td>
      </tr>";
echo "<tr>
        <td>$orderId</td>
        <td>$name</td>
        <td>$address</td>
        <td>$transactionCode</td>
        <td>$total LE</td>
      </tr>";
echo "</table>";

// جدول الأصناف المطلوبة
echo "<h3 style='text-align:center;'>🛒 الأصناف المطلوبة</h3>";
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; margin: 0 auto; text-align: center; width: 90%; font-family: Arial;'>";
echo "<tr style='background: #f2f2f2; font-weight: bold;'>
        <td>اسم المنتج</td>
        <td>الكمية</td>
        <td>السعر</td>
      </tr>";
foreach ($decodedItems as $item) {
    echo "<tr>
            <td>" . htmlspecialchars($item['name']) . "</td>
            <td>" . htmlspecialchars($item['quantity']) . "</td>
            <td>" . htmlspecialchars($item['price']) . "</td>
          </tr>";
}
echo "</table>";

echo "<p style='text-align:center; margin-top:20px;'>سيتم مراجعة العملية والتواصل معك قريبًا</p>";
} else {
        echo "❌ خطأ: لا توجد بيانات أصناف صالحة.";
    }

?>
  <script src="confirm.js"></script>
</body>
</html>