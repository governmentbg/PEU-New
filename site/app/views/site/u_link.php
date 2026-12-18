<?php
/**
 * @var \vakata\views\View $this $this
 * @var ?\site\components\Page $page
 * @var array<int,array{title:string,url:string}> $rows
 */

?>
<?php if ($rows) : ?>
<ul class="u-list my-2">
    <?php foreach ($rows as $v) : ?>
    <li>
        <a href="<?= $this->e($v['url']) ?>" class="u-link-cube">
            <?= $this->e($v['title']) ?>
        </a>
    </li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
