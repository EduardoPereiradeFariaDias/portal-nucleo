<?php
require_once __DIR__ . '/config/auth.php';

if (Auth::logado()) {
    header('Location: /dashboard/index.php');
} else {
    header('Location: /auth/login.php');
}
exit;
