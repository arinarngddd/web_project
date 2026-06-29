<?php
session_start();
require_once 'jwt.php';
jwt_clear_cookie();
header('Location: /webProject/');
exit();
