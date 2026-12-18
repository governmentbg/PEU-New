<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{title:string,link:string}> $links
 * @var string $title
 * @var string $link
 * @var ?string $description
 */
?>

<div class="col-12">
    <div class="bgrnd-db-50 p-4">
        <a href="<?= $this->e($link) ?>" class="text-decoration-underline fs-4 fw-bold text-reset">
            <?= $this->e($title) ?>
        </a>
        <p><?= $this->e($description ?? "") ?></p>
        <?php if (isset($links)) : ?>
        <div class="row g-3 mt-3">
            <?php foreach ($links as $v) : ?>
            <div class="col-md-6">
                <a href="<?= $this->e($v['link']) ?>" class="u-link-cube mb-0">
                    <?= $this->e($v['title']) ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>