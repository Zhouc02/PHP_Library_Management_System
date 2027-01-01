<?php
require __DIR__ . '/layout.php';
$id = requireRole('reader');
$term = field('bookquery', false);
$preferred = null;
if (!postRequest()) {
    $preferred = one('SELECT class_id FROM lend_list JOIN book_info USING(book_id)
        WHERE reader_id=? GROUP BY class_id ORDER BY COUNT(*) DESC, class_id LIMIT 1', [$id])['class_id'] ?? null;
}
$q = searchPattern($term);
$books = rows("SELECT b.*, c.class_name FROM book_info b JOIN class_info c USING(class_id)
    WHERE b.name LIKE ? ESCAPE '!' OR b.book_id LIKE ? ESCAPE '!'
    ORDER BY (b.class_id=?) DESC, b.book_id", [$q, $q, $preferred]);
page('图书查询');
searchForm('请输入图书名或图书号');
if (postRequest() && trim($term) === '') {
    echo '<p class="red">查询不能为空</p>';
} elseif (!$books->num_rows) {
    echo '<p class="red">图书馆暂无此书</p>';
} else {
    booksTable($books, 'reader', $preferred);
}
?>
</body></html>
