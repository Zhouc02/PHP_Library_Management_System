<?php
require __DIR__ . '/layout.php';
requireRole('admin');
if (!isset($editing)) {
    reject('页面不存在。', 404);
}
$id = $editing ? positiveId($_GET['id'] ?? null) : null;
$book = $editing ? one('SELECT * FROM book_info WHERE book_id=?', [$id]) : [];
if ($book === null) {
    reject('图书不存在。', 404);
}
if (postRequest()) {
    $price = trim(field('nprice'));
    $class = positiveId(field('nclass_id'), 2147483647);
    $shelf = filter_var(field('npressmark'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>0,'max_range'=>2147483647]]);
    $state = field('nstate');
    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $price) || $shelf === false ||
        !one('SELECT class_id FROM class_info WHERE class_id=?', [$class])) {
        reject('请检查价格、分类号和书架号。');
    }
    if ($state !== (string)($book['state'] ?? 1)) {
        reject('新增图书状态应为 1，借还状态请通过借阅和归还操作变更。');
    }
    $values = [field('nname'),field('nauthor'),field('npublish'),field('nISBN'),field('nintroduction', false),
        field('nlanguage'),$price,dateField('npubdate'),$class,$shelf];
    if ($editing) {
        change('UPDATE book_info SET name=?,author=?,publish=?,ISBN=?,introduction=?,language=?,
            price=?,pubdate=?,class_id=?,pressmark=? WHERE book_id=?', [...$values,$id]);
    } else {
        change('INSERT INTO book_info(name,author,publish,ISBN,introduction,language,price,pubdate,class_id,pressmark,state)
            VALUES (?,?,?,?,?,?,?,?,?,?,1)', $values);
    }
    redirect('admin_book.php', $editing ? '修改成功！' : '添加成功！');
}
page($editing ? '修改图书' : '增加图书');
?>
<form method="post" class="book-form">
    <?= tokenField() ?>
    <?php foreach ([
        ['name'=>'图书名','author'=>'作者','publish'=>'出版社','ISBN'=>'ISBN','language'=>'语言'],
        ['price'=>'价格','pubdate'=>'出版日期','class_id'=>'分类号','pressmark'=>'书架号','state'=>'图书状态']
    ] as $fields): ?>
    <div class="login-wrapper">
        <?php foreach ($fields as $key=>$label): ?>
        <label><?= $label ?>
            <input class="input-item" name="n<?= $key ?>" placeholder="请输入<?= $editing ? '修改的' : '' ?><?= $label ?>"
                   value="<?= h($book[$key] ?? ($key === 'state' ? 1 : '')) ?>" <?= $key === 'state' ? 'readonly' : '' ?>>
        </label>
        <?php endforeach ?>
    </div>
    <?php endforeach ?>
    <div class="login-wrapper">
        <label>简介<textarea name="nintroduction" rows="30"><?= h($book['introduction'] ?? '') ?></textarea></label>
    </div>
    <div class="buttons">
        <input type="submit" value="<?= $editing ? '修改' : '添加' ?>" class="btn">
        <input type="reset" class="btn">
    </div>
</form>
</body></html>
