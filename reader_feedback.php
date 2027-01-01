<?php
require __DIR__ . '/layout.php';
$id = requireRole('reader');
if (postRequest()) {
    $content = field('backs');
    if (preg_match('/^.{201}/us', $content)) {
        reject('反馈内容请控制在 200 字以内。');
    }
    change('INSERT INTO feedback(reader_id,content,read_status) VALUES (?,?,0)', [$id,$content]);
    redirect('reader_index.php', '已成功发送！');
}
page('问题与反馈', 'single feedback');
?>
<main>
    <form class="login-wrapper" method="post">
        <?= tokenField() ?>
        <div class="header">问题与反馈</div>
        <label>请输入反馈内容，我们将尽快与您联系<textarea rows="20" name="backs" maxlength="200"></textarea></label>
        <input class="btn" type="submit" value="发送">
        <input class="btn" type="reset">
    </form>
</main>
</body></html>
