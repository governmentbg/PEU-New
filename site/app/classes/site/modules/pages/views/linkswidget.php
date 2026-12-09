<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array<int,array{title:string,link:string}>> $columns
 * @var \vakata\http\Uri $url
 * @var ?string $title
 */
?>
<div class="bgrnd-black-50 py-5">
    <div class="container">
        <?php if (isset($title)) : ?>
            <div class="row align-content-center">
                <div class="col-6">
                    <h2 class="section-title"><?= $this->e($title) ?></h2>
                </div>
            </div>
        <?php endif ?>
        <div class="row my-3 g-3 g-md-4">
            <?php foreach ($columns as $column) : ?>
                <div class="col-md-<?= $this->e((string) (12 / count($columns))) ?>">
                    <ul class="u-list my-2">
                        <?php foreach ($column as $link) : ?>
                            <li>
                                <a href="<?= $this->e($url($link['link'])) ?>" class="u-link-cube">
                                    <?= $this->e($link['title']) ?>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>