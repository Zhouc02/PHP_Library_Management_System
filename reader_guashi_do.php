<?php
require __DIR__ . '/mysqli_connect.php';
$id = requireRole('reader');
requirePost();
$state = field('id');
if (!in_array($state, ['0','1'], true)) {
    reject('证件状态错误。');
}
if (change('UPDATE reader_card SET card_state=? WHERE reader_id=? AND card_state=?', [1-$state,$id,$state]) !== 1) {
    reject('证件状态已经改变，请刷新。', 409);
}
redirect('reader_guashi.php', $state ? '挂失成功！' : '已取消挂失！');
