<?php
session_start();
session_unset();
session_destroy();
header("Location:login.php?x=Successfully Logout!!");
exit();
