<?php
require __DIR__ . '/mysqli_connect.php';
requireRole('admin');
$books = rows('SELECT book_id,name,author,publish,language,price,pubdate,class_id,pressmark FROM book_info');
header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . date('YmdHis') . '.xls"');
header('Cache-Control: no-store');
$out = fopen('php://output', 'wb');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, array_column($books->fetch_fields(), 'name'), "\t", '"', '');
while ($row = $books->fetch_row()) {
    foreach ($row as $i => $cell) {
        if (preg_match('/^\s*[=+@-]/', (string)$cell)) {
            $row[$i] = "'" . $cell;
        }
    }
    fputcsv($out, $row, "\t", '"', '');
}
