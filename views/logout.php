<?php
// تسجيل الخروج
session_destroy();
header("Location: ?page=login");
exit();
?>

