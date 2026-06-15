<?php
require_once __DIR__ . '/../config/auth.php';

Auth::logout();
header('Location: /auth/login.php');
exit;
