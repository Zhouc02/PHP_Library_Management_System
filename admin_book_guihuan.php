<?php
require __DIR__ . '/mysqli_connect.php';
requireRole('admin');
requirePost();
$book = positiveId(field('id'));
transaction(function () use ($book) {
    if (change('UPDATE book_info SET state=1 WHERE book_id=? AND state=0', [$book]) !== 1 ||
        change('UPDATE lend_list SET back_date=CURRENT_DATE WHERE book_id=? AND back_date IS NULL', [$book]) !== 1) {
        throw new DomainException('未找到唯一的未还记录，请检查借阅信息。');
    }
});
redirect('admin_book.php', '归还成功！');
