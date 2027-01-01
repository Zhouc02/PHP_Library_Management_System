<?php
require __DIR__ . '/mysqli_connect.php';
requirePost();
$expected = $_SESSION['cap'] ?? '';
unset($_SESSION['cap']);
if ($expected === '' || !hash_equals($expected, field('capt', false))) {
    redirect('index.php', '验证码错误，请重新输入!');
}
$id = positiveId(field('account'), 2147483647);
$password = field('pass');
$admin = one('SELECT password FROM admin WHERE admin_id=?', [$id]);
if ($admin && hash_equals((string)$admin['password'], $password)) {
    $role = 'admin';
} else {
    $reader = one('SELECT passwd FROM reader_card WHERE reader_id=?', [$id]);
    if (!$reader || !hash_equals((string)$reader['passwd'], $password)) {
        redirect('index.php', '用户名或密码错误，请重新输入!');
    }
    $role = 'reader';
}
session_regenerate_id(true);
$_SESSION = ['userid'=>$id, 'role'=>$role, 'csrf'=>bin2hex(random_bytes(32))];
redirect($role . '_index.php');
