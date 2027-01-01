<?php
require __DIR__ . '/layout.php';
requireRole('admin');
$stats = one("SELECT (SELECT COUNT(*) FROM book_info) books, (SELECT COUNT(*) FROM reader_card) readers,
    (SELECT COUNT(*) FROM feedback WHERE read_status='0') pending");
$items = highlights();
page('管理员首页', 'dashboard', ["本图书馆当前共有图书{$stats['books']}本","共有读者{$stats['readers']}位"]);
?>
<main>
    <section class="system">
        <div>系 统 信 息</div>
        <p>当前时间：<?= date('Y-m-d H时') ?></p>
        <p>登&nbsp;&nbsp;录&nbsp;&nbsp;IP：<?= h($_SERVER['REMOTE_ADDR']) ?></p>
        <p>连接状态：<span class="green">正常</span></p>
        <p>待办事项：<?= $stats['pending'] ? '<span class="red">'.$stats['pending'].'个</span>' : '无' ?></p>
        <a href="admin_index.php" class="red">点此刷新系统信息</a>
    </section>
    <section>
        <div>图 书 馆 状 态</div>
        <div class="events">
            <?php foreach ([1=>'今 日 好 书',2=>'书 馆 活 动'] as $type=>$label): ?>
            <div>
                <?= $label ?>
                <div><?= h($items[$type]['title'] ?? '') ?></div>
                <a href="changeAct.php?type=<?= $type ?>">
                    <img src="<?= h($items[$type]['img'] ?? '') ?>" alt="<?= $label ?>">
                </a>
            </div>
            <?php endforeach ?>
        </div>
    </section>
    <section class="rules">
        <div>管 理 员 准 则</div>
        （1） 自觉学习业务知识，不断提高自身业务水平，熟悉掌握本岗位的操作技能，遵守规则，努力做好图书管理的工作任务<br>
        （2） 以读者服务工作为重点，坚持以“读者至上、服务第一、文明礼貌、热情周到”为原则<br>
        （3） 加强与读者交流，为读者提供咨询服务，尽力为其排忧解难<br>
        （4） 保持室内外环境清洁，为读者创造理想的读书环境，营造良好的学习氛围<br>
        （5） 做好室内的安全、防火、防盗等工作，正确使用和保管好各种设备设施，做好设施的保养和清洁工作，确保图书馆的正常运作<br>
        （6） 办理好读者的借书的登记及有关手续，妥善处理超期、遗失、损坏图书、偷书等违约事宜
    </section>
</main>
</body></html>
