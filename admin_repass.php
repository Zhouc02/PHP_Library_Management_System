<?php
require __DIR__ . '/layout.php';
$id = requireRole('admin');
if (postRequest()) {
    $pass = field('pass1');
    if ($pass !== field('pass2') || preg_match('/^.{16}/us', $pass)) {
        reject('请确保两次密码相同，且不超过 15 个字符。');
    }
    change('UPDATE admin SET password=? WHERE admin_id=?', [$pass,$id]);
    $_SESSION = [];
    redirect('index.php', '密码修改成功！请重新登录！');
}
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>图书馆 || 管理员密码修改</title>
    <link rel="stylesheet" href="legacy.css">
</head>
<body class="admin">
<nav>
    <a class="brand" href="admin_index.php">图书馆管理系统</a>
    <a href="admin_index.php">主页</a>
    <details>
        <summary>书籍管理</summary>
        <div><a href="admin_book.php">全部书籍</a><a href="admin_book_add.php">增加图书</a></div>
    </details>
    <details>
        <summary>读者管理</summary>
        <div><a href="admin_reader.php">全部读者</a><a href="admin_reader_add.php">增加读者</a></div>
    </details>
    <a href="admin_borrow_info.php">借还管理</a>
    <a class="active" href="admin_repass.php">密码修改</a>
    <a href="index.php">退出</a>
</nav>
<h3><?= $id ?>号管理员，您好</h3>
<h4>修改您的密码：</h4>
<form method="post">
    <?= tokenField() ?>
    <input type="password" name="pass1" placeholder="请输入新的密码" maxlength="15">
    <input type="password" name="pass2" placeholder="确认新的密码" maxlength="15">
    <input type="submit" value="提交">
    <input type="reset" value="重置">
</form>
</body></html>
