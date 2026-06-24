<?php
// logout.php — تسجيل الخروج بأمان
session_start();
session_unset();
session_destroy();

session_start();
$_SESSION['flash'] = "تم تسجيل خروجك بنجاح. نراك قريباً! 👋";
$_SESSION['flash_type'] = "success";

header('Location: auth.php');
exit;
