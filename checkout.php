<?php
// ✅ استقبال بيانات الطلب من الزرار
if (isset($_POST['orderData'])) {
    $orderData = json_decode($_POST['orderData'], true);
    $orderId = $orderData['orderId'];
    $total = $orderData['total'];
    $cartItems =$orderData['items'];

     $firstItem = $cartItems[0] ?? null;
    $sellerId  = $firstItem['sellerId'] ?? null;

    // 🆕 استدعاء رقم المحفظة من قاعدة البيانات
    $walletNumber = "غير متوفر";
    if ($sellerId) {
        $conn = new mysqli("localhost", "u934254776_abanoub", "Mariamhebamama55", "u934254776_form");
        if (!$conn->connect_error) {
            $conn->set_charset("utf8mb4");
            $sql_wallet = "SELECT vodafone_cash FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql_wallet);
            $stmt->bind_param("i", $sellerId);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $walletNumber = $row['vodafone_cash'];
            }
            $stmt->close();
            $conn->close();
        }
    }
} else {
    // لو اتفتحت الصفحة من غير بيانات
    header("Location: cart.html");
    exit();
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta charset="UTF-8">
  <title>إتمام الدفع</title>
  <style>
    body { font-family: Arial; text-align: center; background: #f9f9f9; }
    form {display: grid; padding: 4px; justify-content: center; gap: 5px;}
    p {box-shadow: 0px 3px 10px;}
    b {
    color: red;
     }
    .box { margin: 46px auto;
    padding: 20px;
    font-weight: bold;
    direction: rtl;
    width: 74%;
    background: white;
    border-radius: 10px;
    box-shadow: 7px 5px 15px rgb(0 0 0 / 65%); }
    .order-id { font-size: 18px; color: #444; margin-bottom: 10px; }
    .total { font-size: 20px; font-weight: bold; margin: 15px 0; }
    .wallet { font-size: 18px; color: #000000ff; margin-bottom: 20px; }
    button { padding: 10px 20px; font-size: 16px; cursor: pointer; border: none; background: #d32f2f; color: white; border-radius: 5px; }
  </style>
</head>
<body>
  <div class="box">
    <h2>إتمام عملية الدفع</h2>
    <p class="order-id">رقم الطلب: <b><?php echo $orderId; ?></b></p>
    <p class="total">المبلغ المستحق: <b><?php echo number_format($total, 2); ?> ج.م</b></p>
   <p class="wallet">
    قم بتحويل المبلغ على رقم المحفظة: 
    <b><?php echo htmlspecialchars($walletNumber); ?></b>
</p>


    
    <form id="checkoutForm" action="confirm.php" method="POST">
      <!-- رقم الطلب -->
      <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($orderId, ENT_QUOTES, 'UTF-8'); ?>">

      <!-- الاصناف (JSON) -->
      <input type="hidden" name="items" value='<?php echo htmlspecialchars(json_encode($cartItems, JSON_UNESCAPED_UNICODE), ENT_QUOTES, "UTF-8"); ?>'>

      <!-- المجموع -->
      <input type="hidden" name="total" value="<?php echo htmlspecialchars($total, ENT_QUOTES, 'UTF-8'); ?>">

      <!-- اسم العميل -->
      <label>الاسم:</label>
      <input type="text" name="name" required>

      <!-- عنوان العميل -->
<label>العنوان:</label>
<textarea name="address" rows="3" required></textarea>

      <!-- كود التحويل -->
      <label>رقم التحويل:</label>
      <input type="text" name="transaction_code" required>

      <button type="submit">تأكيد الدفع</button>
    </form>
  </div>
</body>
</html>