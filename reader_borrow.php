<?php
require __DIR__ . '/layout.php';
$id = requireRole('reader');
$loans = rows('SELECT l.sernum,l.book_id,b.name,l.lend_date,l.back_date FROM lend_list l
    LEFT JOIN book_info b USING(book_id) WHERE l.reader_id=?', [$id]);
page('我的借阅');
echo '<p>您已借阅的书目如下</p>';
tableStart(['借阅流水号','图书号','图书名','借阅日期','归还日期']);
foreach ($loans as $r) {
    echo '<tr>';
    cells($r);
    echo '</tr>';
}
tableEnd();
?>
</body></html>
