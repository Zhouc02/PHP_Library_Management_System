<?php
require __DIR__ . '/layout.php';
requireRole('admin');
$type = positiveId($_GET['type'] ?? null, 2);
$event = one('SELECT img,title,content FROM today WHERE type=?', [$type]);
if (!$event) {
    reject('活动不存在。', 404);
}
if (postRequest()) {
    change('UPDATE today SET img=?,title=?,content=? WHERE type=?',
        [field('img'),field('title'),field('content', false),$type]);
    redirect('admin_index.php', '修改成功！');
}
page('更改活动', 'single event');
?>
<main>
    <form class="login-wrapper" method="post">
        <?= tokenField() ?>
        <div class="header">修改活动</div>
        <input class="input-item" name="img" placeholder="请输入图片链接" value="<?= h($event['img']) ?>">
        <input class="input-item" name="title" placeholder="请输入活动标题" value="<?= h($event['title']) ?>">
        <textarea rows="20" name="content"><?= h($event['content']) ?></textarea>
        <input class="btn" type="submit" value="修改">
        <input class="btn" type="reset">
    </form>
</main>
</body></html>
