<?php
require_once __DIR__ . '/mysqli_connect.php';

function page(string $title, string $class = '', array $stats = []): void
{
    $admin = $_SESSION['role'] === 'admin';
    $links = $admin
        ? ['admin_index'=>'主页','admin_book'=>'全部图书','admin_book_add'=>'增加图书',
           'admin_reader'=>'全部读者','admin_reader_add'=>'增加读者','admin_borrow_info'=>'借还管理','admin_feedback'=>'用户反馈']
        : ['reader_index'=>'主页','reader_querybook'=>'图书查询','reader_borrow'=>'我的借阅',
           'reader_info'=>'个人信息','reader_repass'=>'密码修改','reader_feedback'=>'客服反馈'];
    if ($class === 'loss') {
        unset($links['reader_feedback']);
        $links['reader_guashi'] = '证件挂失';
    }
    $greeting = $admin ? $_SESSION['userid'].'号管理员，您好'
        : one('SELECT name FROM reader_card WHERE reader_id=?', [$_SESSION['userid']])['name'].'同学，您好';
    ?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="imgs/logo.png">
    <link rel="stylesheet" href="top.css">
    <title><?= h($title) ?></title>
</head>
<body class="<?= $admin ? 'admin' : 'reader' ?> <?= h($class) ?>">
<script src="cav.js" zIndex="-1"></script>
<script src="mouseLine.js"></script>
<nav>
    <?php foreach ($links as $path=>$label): ?>
        <?php if ($path === 'admin_feedback'): ?>
        <form method="post" action="admin_feedback.php"><?= tokenField() ?><button><?= $label ?></button></form>
        <?php else: ?>
        <a href="<?= $path ?>.php"><?= $label ?></a>
        <?php endif ?>
    <?php endforeach ?>
    <div class="summary">
        <span><?= h($greeting) ?></span>
        <?php foreach ($stats as $stat): ?><span><?= h($stat) ?></span><?php endforeach ?>
    </div>
    <a class="logout" href="index.php">退出</a>
</nav>
<?php showNotice();
}

function searchForm(string $placeholder, bool $download = false, bool $loan = false): void
{
    ?>
    <form method="post" class="search">
        <?= tokenField() ?>
        <input type="text" name="<?= $loan ? 'borrower' : 'bookquery' ?>" placeholder="<?= h($placeholder) ?>">
        <input type="submit" value="<?= $loan ? '借阅' : '查询' ?>">
        <?php if ($download): ?><input type="button" value="下载xls表格" onclick="location.href='output.php'"><?php endif ?>
    </form>
    <?php
}

function actionButton(string $path, int $id, string $label, string $class): void
{
    ?>
    <form method="post" action="<?= h($path) ?>">
        <?= tokenField() ?>
        <button class="action <?= h($class) ?>" name="id" value="<?= $id ?>"><?= h($label) ?></button>
    </form>
    <?php
}

function tableStart(array $headers): void
{
    echo '<div class="scroll" tabindex="0"><table class="hovertable"><thead><tr>';
    foreach ($headers as $header) {
        echo '<th>', h($header), '</th>';
    }
    echo '</tr></thead><tbody>';
}

function cells(array $values): void
{
    foreach ($values as $value) {
        echo '<td>', h($value), '</td>';
    }
}

function tableEnd(): void
{
    echo '</tbody></table></div>';
}

function booksTable(mysqli_result $books, string $view, ?int $preferred = null): void
{
    $headers = ['图书号','图书名','作者','出版社','ISBN','语言','价格','出版日期'];
    $extra = match ($view) {
        'reader' => ['分类','书架号','简介','状态'],
        'loan' => ['分类号','分类名','书架号'],
        'admin' => ['分类号','分类名','书架号','状态','修改','删除','借阅']
    };
    tableStart(array_merge($headers, $extra));
    foreach ($books as $book) {
        $id = (int)$book['book_id'];
        echo $preferred !== null && $preferred == $book['class_id'] ? '<tr class="preferred">' : '<tr>';
        cells([$id,$book['name'],$book['author'],$book['publish'],$book['ISBN'],$book['language'],
            $book['price'],$book['pubdate']]);
        if ($view === 'reader') {
            cells([$book['class_name'],$book['pressmark'],$book['introduction']]);
        } else {
            cells([$book['class_id'],$book['class_name'],$book['pressmark']]);
        }
        if ($view !== 'loan') {
            echo match ((string)$book['state']) {
                '1' => '<td class="green">在馆</td>',
                '0' => '<td class="red">已借出</td>',
                default => '<td>无状态信息</td>'
            };
        }
        if ($view === 'admin') {
            echo '<td><a href="admin_book_edit.php?id=', $id, '">修改</a></td><td>';
            actionButton('admin_book_del.php', $id, '删除', 'red');
            echo '</td><td>';
            if ($book['state'] == 1) {
                echo '<a class="gold" href="admin_book_jiechu.php?id=', $id, '">借阅</a>';
            } elseif ((string)$book['state'] === '0') {
                actionButton('admin_book_guihuan.php', $id, '归还', 'gold');
            }
            echo '</td>';
        }
        echo '</tr>';
    }
    tableEnd();
}

function gallery(string $name): void
{
    echo '<div class="gallery ', h($name), '">';
    for ($i=1; $i<=5; $i++) {
        echo '<img src="imgs/reader_', h($name), '_img', $i, '.jpg" alt="">';
    }
    echo '</div>';
}

function highlights(): array
{
    $items = [];
    foreach (rows('SELECT type,img,title,content FROM today') as $item) {
        $items[$item['type']] = $item;
    }
    return $items;
}
