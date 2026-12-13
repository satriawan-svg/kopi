<?php require_once __DIR__.'/../config/config.php'; csrf_check(); session_destroy(); header('Location: login.php');
