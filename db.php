<?php

$host = "localhost";  // السيرفر (افتراضي)
$dbname = "u934254776_form";   // اسم قاعدة البيانات
$dbuser = "u934254776_abanoub";     // اسم المستخدم الافتر اضي في XAMPP
$dbpass = "Mariamhebamama55";         // الباسورد (افتراضي بيكون فاضي في XAMPP)

// الاتصال
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
?>
