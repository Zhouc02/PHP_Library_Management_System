<?php
require __DIR__ . '/layout.php';
requireRole('admin');
$book = positiveId($_GET['id'] ?? null);
if (postRequest()) {
    $reader = positiveId(field('borrower'), 2147483647);
    transaction(function () use ($reader, $book) {
        $card = one('SELECT card_state FROM reader_card WHERE reader_id=? FOR UPDATE', [$reader]);
        if (!$card || $card['card_state'] != 1) {
            throw new DomainException('读者证不存在或已挂失。');
        }
        if (change('UPDATE book_info SET state=0 WHERE book_id=? AND state=1', [$book]) !== 1 ||
            one('SELECT sernum FROM lend_list WHERE book_id=? AND back_date IS NULL FOR UPDATE', [$book])) {
            throw new DomainException('图书不存在或已借出。');
        }
        change('INSERT INTO lend_list(book_id,reader_id,lend_date) VALUES (?,?,CURRENT_DATE)', [$book,$reader]);
    });
    redirect('admin_book.php', '借阅成功！');
}
$books = rows('SELECT b.*,c.class_name FROM book_info b JOIN class_info c USING(class_id) WHERE b.book_id=?', [$book]);
if (!$books->num_rows) {
    reject('图书不存在。', 404);
}
page('借阅图书');
searchForm('请输入借阅人读者证号', false, true);
booksTable($books, 'loan');
?>
</body></html>
