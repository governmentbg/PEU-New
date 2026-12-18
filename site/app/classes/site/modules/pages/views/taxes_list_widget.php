<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{title:string,link:string,description:string}> $links
 */
?>
<div class="col-12">
<ul class="u-list my-5">
    <?php foreach ($links as $v) : ?>
    <li class="mb-3">
        <a href="<?= $this->e($v['link']) ?>" class="u-link-cube mb-0">
            <?= $this->e($v['title']) ?>
        </a>
        <small class="d-block ms-4">
            <?= $this->e($v['description']) ?>
        </small>
    </li>
    <?php endforeach; ?>
</ul>
</div>
