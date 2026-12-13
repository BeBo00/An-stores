<!DOCTYPE html>
<html>
    <head>
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      </head>
      <body>
 <?php
session_start(); // نبدأ السيشن

$host = "localhost";
$user = "u934254776_abanoub";
$pass = "Mariamhebamama55";
$dbname = "u934254776_form";

// الاتصال بقاعدة البيانات
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // نجيب بيانات المستخدم
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // لو الباسورد مش متشفر (مخزن عادي)
        if ($password === $user['password']) {
            // نعمل سيشن للمستخدم
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            echo "
<style>
#msgBox {
  position: fixed;
  top: 20px;
  left: 50%;
  width: 80%;
  transform: translateX(-50%);
  background: #4CAF50;
  color: white;
  padding: 15px 25px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: bold;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  z-index: 9999;
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
}
#msgBox.show {
  opacity: 1;
}
</style>

<div id='msgBox'>✅ Login successful!</div>

<script>
  const msg = document.getElementById('msgBox');
  msg.classList.add('show');
  setTimeout(() => {
    msg.classList.remove('show');
    window.location='welcome.php';
  }, 2000);
</script>
";
        } else {
            echo "<style> #msgBox {
  position: fixed;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  background: #ff0000ff;
  color: white;
  padding: 15px 25px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: bold;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  z-index: 9999;
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
}
#msgBox.show {
  opacity: 1;
}
</style>

<div id='msgBox'>Wrong password!!</div>

<script>
  const msg = document.getElementById('msgBox');
  msg.classList.add('show');
  setTimeout(() => {
    msg.classList.remove('show');
    window.location='index.html';
  }, 2000);
</script>
";
        }
    } else {
        echo "<style> #msgBox {
  position: fixed;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  background: #ff0000ff;
  color: white;
  padding: 15px 25px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: bold;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  z-index: 9999;
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
}
#msgBox.show {
  opacity: 1;
}
</style>

<div id='msgBox'>Email Not Found!!</div>

<script>
  const msg = document.getElementById('msgBox');
  msg.classList.add('show');
  setTimeout(() => {
    msg.classList.remove('show');
    window.location='index.html';
  }, 2000);
</script>
";
    }
}
?>

    </body>
</html>
