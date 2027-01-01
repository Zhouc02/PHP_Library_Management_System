<?php
require __DIR__ . '/layout.php';
$id = requireRole('reader');
$stats = one('SELECT COUNT(*) loans, SUM(DATE_ADD(lend_date, INTERVAL 1 MONTH)<CURRENT_DATE) overdue
    FROM lend_list WHERE reader_id=? AND back_date IS NULL', [$id]);
$items = highlights();
page('用户首页', 'home', ["您目前共借阅{$stats['loans']}本书",
    $stats['overdue'] ? "有{$stats['overdue']}本书已超期，请您及时归还" : '您当前没有超期且未归还的书']);
?>
<div id="mycarousel">
    <?php foreach (['store001.jpg','store002.jpg','store003.png'] as $i=>$image): ?>
    <img src="imgs/<?= $image ?>" alt="图书馆 <?= $i+1 ?>" <?= $i ? 'hidden' : '' ?>>
    <?php endforeach ?>
    <button class="prev" aria-label="上一张">‹</button>
    <button class="next" aria-label="下一张">›</button>
    <div class="dots">
        <?php for ($i=1; $i<=3; $i++): ?><button aria-label="第 <?= $i ?> 张"></button><?php endfor ?>
    </div>
</div>
<script>
const carousel = document.getElementById('mycarousel');
const slides = carousel.querySelectorAll('img');
const dots = carousel.querySelectorAll('.dots button');
let current = 0;
function showSlide(i) {
    current = (i + slides.length) % slides.length;
    slides.forEach((slide,n) => slide.hidden = n !== current);
    dots.forEach((dot,n) => dot.classList.toggle('active', n === current));
}
carousel.querySelector('.prev').onclick = () => showSlide(current - 1);
carousel.querySelector('.next').onclick = () => showSlide(current + 1);
dots.forEach((dot,n) => dot.onclick = () => showSlide(n));
showSlide(0);
</script>
<?php foreach ([1=>'今日好书',2=>'书馆活动'] as $type=>$label):
    $item = $items[$type] ?? [];
?>
<section class="feature feature-<?= $type ?>">
    <div class="vertical"><?= $label ?></div>
    <div class="copy">
        <div><?= h($item['title'] ?? '') ?></div>
        <?= nl2br(h(preg_replace('~<br\s*/?>~i', "\n", $item['content'] ?? ''))) ?>
    </div>
    <img src="<?= h($item['img'] ?? '') ?>" alt="<?= $label ?>">
</section>
<?php endforeach ?>
<footer>
    <div>温馨提示：借阅图书后请保持图书完整，若有损坏或丢失，本图书馆有权追究法律责任，爱护书籍，人人有责</div>
    <div>校图书馆，版权所有</div>
</footer>
</body></html>
