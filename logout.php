<?php
session_start();
session_unset(); // نمسح كل بيانات السيشن
session_destroy(); // ننهي السيشن

header("Location: index.html");
exit;
?>
