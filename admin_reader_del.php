<?php
require __DIR__ . '/mysqli_connect.php';
requireRole('admin');
requirePost();
$id = positiveId(field('id'), 2147483647);
transaction(function () use ($id) {
    if (!one('SELECT reader_id FROM reader_card WHERE reader_id=? FOR UPDATE', [$id])) {
        throw new DomainException('读者不存在。');
    }
    if (one('SELECT sernum FROM lend_list WHERE reader_id=? AND back_date IS NULL FOR UPDATE', [$id])) {
        throw new DomainException('读者有图书尚未归还。');
    }
    change('DELETE FROM reader_card WHERE reader_id=?', [$id]);
    change('DELETE FROM reader_info WHERE reader_id=?', [$id]);
});
redirect('admin_reader.php', '删除成功！');
