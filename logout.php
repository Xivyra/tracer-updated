<?php
session_start();
session_destroy();
header("Location: adminKo/admin_login.php");
exit;