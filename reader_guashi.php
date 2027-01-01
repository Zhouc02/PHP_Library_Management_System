<?php
require __DIR__ . '/layout.php';
$id = requireRole('reader');
$state = one('SELECT card_state FROM reader_card WHERE reader_id=?', [$id])['card_state'];
page('证件挂失', 'loss');
?>
<h4>您当前证件状态为：<br><?= $state ? '正常' : '挂失' ?></h4>
<?php actionButton('reader_guashi_do.php', $state, $state ? '点此挂失' : '点此取消挂失', ''); ?>
</body></html>
