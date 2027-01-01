<?php
require __DIR__ . '/layout.php';
requireRole('admin');
$q = searchPattern(field('bookquery', false));
$readers = rows("SELECT r.*, c.card_state FROM reader_info r JOIN reader_card c USING(reader_id)
    WHERE r.name LIKE ? ESCAPE '!' OR r.reader_id LIKE ? ESCAPE '!'", [$q, $q]);
page('全部读者');
searchForm('请输入读者姓名或读者证号');
tableStart(['读者证号','姓名','性别','生日','居住地','电话','读者状态','修改','删除']);
foreach ($readers as $r) {
    echo '<tr>';
    cells([$r['reader_id'],$r['name'],$r['sex'],$r['birth'],$r['address'],$r['telcode'],$r['card_state'] ? '正常' : '挂失']);
    echo '<td><a href="admin_reader_edit.php?id=', (int)$r['reader_id'], '">修改</a></td><td>';
    actionButton('admin_reader_del.php', $r['reader_id'], '删除', 'red');
    echo '</td></tr>';
}
tableEnd();
?>
</body></html>
