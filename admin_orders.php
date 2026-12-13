<?php
// ✅ الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "u934254776_abanoub";
$password = "Mariamhebamama55";
$dbname = "u934254776_form";

$conn = new mysqli($servername, $username, $password, $dbname);

// ✅ لو في مشكلة اتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// ✅ قراءة كل الطلبات
$sql = "SELECT * FROM voda_payments ORDER BY id DESC";



$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - الطلبات</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
            direction: rtl;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #007BFF;
            color: #fff;
        }
        tr:nth-child(even) {background: #f9f9f9;}
        .actions button {
            padding: 5px 10px;
            margin: 2px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .done { background: #28a745; color: white; }
        .reject { background: #dc3545; color: white; }
        .delete { background: #6c757d; color: white; }
    </style>
</head>
<body>

<h2>📦 الطلبات الجديدة</h2>

<table>
    <tr>
        <th>#</th>
        <th>رقم الطلب</th>
        <th>اسم العميل</th>
        <th>كود التحويل</th>
        <th>الأصناف</th>
        <th>الإجمالي</th>
        <th>التاريخ</th>
        <th>إجراءات</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['order_id']."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['transaction_code']."</td>";
            echo "<td>".$row['items']."</td>";
            echo "<td>".$row['total']."</td>";
            echo "<td>".$row['created_at']."</td>"; // لازم يكون عندك عمود created_at
            echo "<td class='actions'>
                    <button class='done'>تم</button>
                    <button class='reject'>رفض</button>
                    <button class='delete'>حذف</button>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8'>لا يوجد طلبات حالياً</td></tr>";
    }
    ?>
</table>

</body>
</html>

<?php $conn->close(); ?>
