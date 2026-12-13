<?php
include 'db.php'; // استدعاء الاتصال

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? htmlspecialchars(trim($_POST['username'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $vodafone_cash = isset($_POST['vodafone_cash']) ? htmlspecialchars(trim($_POST['vodafone_cash'])) : '';

    if (empty($username) || empty($email) || empty($password) || empty($vodafone_cash)) {
        echo "<script>
                alert('⚠️ كل الحقول مطلوبة');
                window.location.href = 'index.html';
              </script>";
        exit;
    }

    // ✅ تحقق هل الايميل موجود بالفعل
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
                alert('❌ الايميل ده مسجل قبل كده');
                window.location.href = 'signup.html';
              </script>";
        exit;
    }

    // ✅ تشفير الباسورد
    $passwordToSave = ($password);

    // ✅ إدخال البيانات (مع vodafone_cash)
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, vodafone_cash) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $passwordToSave, $vodafone_cash);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ تم التسجيل بنجاح!');
                window.location.href = 'index.html';
              </script>";
    } else {
        echo "<script>
                alert('❌ خطأ: " . $stmt->error . "');
                window.location.href = 'index.html';
              </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
