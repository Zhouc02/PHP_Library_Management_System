<?php
require __DIR__ . '/mysqli_connect.php';
requireRole('admin');
requirePost();
$id = positiveId(field('id'));
if (change('DELETE FROM book_info WHERE book_id=? AND state=1
    AND NOT EXISTS (SELECT 1 FROM lend_list WHERE book_id=? AND back_date IS NULL)', [$id,$id]) !== 1) {
    reject('图书不存在或尚未归还。', 409);
}
redirect('admin_book.php', '删除成功！');
