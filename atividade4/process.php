<?php
require_once 'functions.php';

$name = sanitize_input($_POST['name'] ?? '');

if ($name === '') {
    header('Location: index.php');
    exit;
}

set_user_cookie($name);
header('Location: index.php');
exit;
