<?php
require __DIR__ . '/profile.php';
$id = requireRole('reader');
if (postRequest()) {
    saveProfile($id, false);
}
$r = one('SELECT name,sex,birth,address,telcode FROM reader_info WHERE reader_id=?', [$id]);
if (!$r) {
    reject('读者不存在。', 404);
}
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>图书馆 || 个人信息修改</title>
    <link rel="stylesheet" href="legacy.css">
</head>
<body>
<h1>个人信息修改</h1>
<form method="post">
    <?= tokenField() ?>
    <?php foreach (['name'=>'姓名','sex'=>'性别','birth'=>'生日','address'=>'地址','telcode'=>'电话'] as $key=>$label): ?>
    <label><span><?= $label ?></span><input value="<?= h($r[$key]) ?>" name="<?= $key ?>" type="text"></label>
    <?php endforeach ?>
    <input type="submit" value="确认">
    <input type="reset" value="重置">
</form>
</body></html>
