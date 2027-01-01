<?php
require __DIR__ . '/layout.php';
requireRole('admin');
$query = 'SELECT f.reader_id,r.name,f.content,f.read_status FROM feedback f JOIN reader_info r USING(reader_id)';
if (postRequest()) {
    transaction(function () use (&$feedback, $query) {
        $feedback = rows($query . ' FOR UPDATE');
        change("UPDATE feedback SET read_status='1' WHERE read_status='0'");
    });
} else {
    $feedback = rows($query);
}
page('用户反馈');
tableStart(['读者证号','读者姓名','反馈内容','状态']);
foreach ($feedback as $r) {
    echo '<tr>';
    cells([$r['reader_id'],$r['name'],$r['content']]);
    echo $r['read_status'] ? '<td class="green">已读</td>' : '<td class="red">未读</td>';
    echo '</tr>';
}
tableEnd();
?>

</body></html>
