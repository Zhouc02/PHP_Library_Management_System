<?php
require __DIR__ . '/layout.php';
requireRole('admin');
$q = searchPattern(field('bookquery', false));
$loans = rows("SELECT l.*, b.name, DATE_ADD(l.lend_date, INTERVAL 1 MONTH) AS due
    FROM lend_list l LEFT JOIN book_info b USING(book_id)
    WHERE b.name LIKE ? ESCAPE '!' OR l.reader_id LIKE ? ESCAPE '!' OR l.book_id LIKE ? ESCAPE '!'",
    [$q, $q, $q]);
page('借阅信息');
searchForm('请输入图书名,图书号或读者证号');
tableStart(['借书流水号','图书号','图书名','读者号','借出日期','应还日期','实还日期','归还状态','是否超期']);
foreach ($loans as $r) {
    echo '<tr>';
    cells([$r['sernum'],$r['book_id'],$r['name'],$r['reader_id'],$r['lend_date'],$r['due'],$r['back_date']]);
    echo $r['back_date'] ? '<td class="green">已归还</td>' : '<td class="red">未归还</td>';
    cells([($r['back_date'] ?? date('Y-m-d')) > $r['due'] ? '已超期' : '未超期']);
    echo '</tr>';
}
tableEnd();
?>
</body></html>
