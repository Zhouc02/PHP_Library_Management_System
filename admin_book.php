<?php
require __DIR__ . '/layout.php';
requireRole('admin');
$q = searchPattern(field('bookquery', false));
$books = rows("SELECT b.*, c.class_name FROM book_info b JOIN class_info c USING(class_id)
    WHERE b.name LIKE ? ESCAPE '!' OR b.book_id LIKE ? ESCAPE '!'", [$q, $q]);
page('全部书籍');
searchForm('请输入图书名或图书号', true);
booksTable($books, 'admin');
?>
</body></html>
