<?php
require __DIR__ . '/layout.php';
$id = requireRole('reader');
if (postRequest()) {
    $pass = field('pass1');
    if ($pass !== field('pass2') || preg_match('/^.{16}/us', $pass)) {
        reject('请确保两次密码相同，且不超过 15 个字符。');
    }
    change('UPDATE reader_card SET passwd=? WHERE reader_id=?', [$pass,$id]);
    $_SESSION = [];
    redirect('index.php', '密码修改成功！请重新登录！');
}
page('密码修改', 'profile password');
?>
<main>
    <form class="login-wrapper" method="post">
        <?= tokenField() ?>
        <div class="header">修改密码</div>
        <input class="input-item" name="pass1" type="password" placeholder="请输入新的密码" maxlength="15">
        <input class="input-item" name="pass2" type="password" placeholder="请再次确认密码" maxlength="15">
        <input class="btn" type="submit">
        <input class="btn" type="reset">
    </form>
    <?php gallery('repass') ?>
</main>
</body></html>
