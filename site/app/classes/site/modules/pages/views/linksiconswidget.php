<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{icon:string,title:string,link:string}> $links
 * @var \vakata\http\Uri $url
 * @var ?string $title
 */
?>

<div class="container">
    <section class="py-3">
        <?php if (isset($title)) : ?>
            <h2 class="section-title my-3"><?= $this->e($title) ?></h2>
        <?php endif ?>
        <div class="row my-3 g-3 g-md-4">
            <?php foreach ($links as $link) : ?>
                <div class="col-md-6 col-lg-4">
                    <a href="<?= $this->e($url($link['link'])) ?>" class="service-card">
                        <div class="serrvice-card__icon">
                            <span class="material-symbols-outlined" aria-disabled="true">
                                <?= $this->e($link['icon']) ?>
                            </span>
                        </div>
                        <div class="service-card__name"><?= $this->e($link['title']) ?></div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </section>
    <hr>
</div>