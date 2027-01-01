<?php
require __DIR__ . '/layout.php';

function saveProfile(int $id, bool $admin, bool $new = false): void
{
    $prefix = $admin ? 'n' : '';
    $newId = $admin ? positiveId(field('nid'), 2147483647) : $id;
    $name = field($prefix.'name');
    $sex = field($prefix.'sex', false);
    if (!in_array($sex, ['男','女',''], true)) {
        reject('性别输入有误。');
    }
    $data = [$newId,$name,$sex,dateField($prefix.'birth'),field($prefix.'address', false),field($admin ? 'ntel' : 'telcode')];
    transaction(function () use ($new, $id, $newId, $name, $data) {
        if ($new) {
            change('INSERT INTO reader_info(reader_id,name,sex,birth,address,telcode) VALUES (?,?,?,?,?,?)', $data);
            change('INSERT INTO reader_card(reader_id,name) VALUES (?,?)', [$newId,$name]);
            return;
        }
        if (!one('SELECT reader_id FROM reader_card WHERE reader_id=? FOR UPDATE', [$id])
            || !one('SELECT reader_id FROM reader_info WHERE reader_id=? FOR UPDATE', [$id])) {
            throw new DomainException('读者不存在。');
        }
        change('UPDATE reader_info SET reader_id=?,name=?,sex=?,birth=?,address=?,telcode=? WHERE reader_id=?',
            [...$data,$id]);
        change('UPDATE reader_card SET reader_id=?,name=? WHERE reader_id=?', [$newId,$name,$id]);
        if ($newId !== $id) {
            change('UPDATE lend_list SET reader_id=? WHERE reader_id=?', [$newId,$id]);
            change('UPDATE feedback SET reader_id=? WHERE reader_id=?', [$newId,$id]);
        }
    });
    redirect($admin ? 'admin_reader.php' : 'reader_info.php', $new ? '读者添加成功！初始密码为111111' : '修改成功！');
}

function profileForm(int $id, bool $admin, bool $new = false): void
{
    if (postRequest()) {
        saveProfile($id, $admin, $new);
    }
    $r = $new ? [] : one('SELECT * FROM reader_info WHERE reader_id=?', [$id]);
    if ($r === null) {
        reject('读者不存在。', 404);
    }
    $prefix = $admin ? 'n' : '';
    $title = !$admin ? '您的个人信息' : ($new ? '添加新的读者' : '读者信息修改');
    page($title, $admin ? 'single' : 'profile');
    ?>
    <main>
        <form class="login-wrapper" method="post">
            <?= tokenField() ?>
            <div class="header"><?= $title ?></div>
            <?php if ($admin): ?>
            <input class="input-item" name="nid" placeholder="请输入读者证号" value="<?= h($r['reader_id'] ?? '') ?>">
            <?php endif ?>
            <?php foreach (['name'=>'姓名','birth'=>'生日','address'=>'地址','telcode'=>'电话'] as $key=>$label): ?>
            <input class="input-item" name="<?= $admin && $key === 'telcode' ? 'ntel' : $prefix.$key ?>"
                   placeholder="请输入<?= $new ? '读者' : '' ?><?= $label ?>" value="<?= h($r[$key] ?? '') ?>">
            <?php endforeach ?>
            <div class="sex">
                <?php foreach (['男','女'] as $choice): ?>
                <label><input type="radio" name="<?= $prefix ?>sex" value="<?= $choice ?>"
                    <?= ($r['sex'] ?? '') === $choice ? 'checked' : '' ?>><?= $choice ?></label>
                <?php endforeach ?>
            </div>
            <input class="btn" type="submit" value="<?= $new ? '添加' : '提交' ?>">
            <input class="btn" type="reset">
        </form>
        <?php if (!$admin): gallery('info'); endif ?>
    </main>
    </body></html>
    <?php
}
