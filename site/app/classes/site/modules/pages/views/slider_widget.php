<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{title:string,subtitle:?string,image:\vakata\files\File,button:?string,link:?string}> $items
 * @var array<int,array{icon:string,title:string,link:string}> $links
 * @var \vakata\http\Uri $url
 * @var callable $upload
 */
?>
<?php if (count($items)) : ?>
    <div class="container">
        <section class="py-3">
            <div class="row g-3">
                <div class="col-lg-<?= $this->e(count($links) ? '8' : '12') ?>">
                    <div class="intro-slider carousel-mini">
                        <div class="carousel-mini-slides">
                            <?php foreach ($items as $item) : ?>
                                <div class="carousel-mini-item carousel-mini-item-invisible">
                                    <div class="intro-slide">
                                        <div class="container">
                                            <div class="intro-slide__content">
                                                <h2 class="intro-slide__title">
                                                    <?= $this->e($item['title']) ?>
                                                </h2>
                                                <?php if (isset($item['subtitle'])) : ?>
                                                    <p><?= $this->e($item['subtitle']) ?></p>
                                                <?php endif ?>
                                                <?php if (isset($item['button']) && isset($item['link'])) : ?>
                                                    <a class="btn u-btn u-btn--inverted"
                                                        href="<?= $this->e($url($item['link'])) ?>">
                                                        <?= $this->e($item['button']) ?>
                                                    </a>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                        <div class="intro-slide__image__container">
                                            <img class="intro-slide__blur"
                                                src="<?= $this->e($url($upload(
                                                    $item['image']->id(),
                                                    [ 'w' => 1300 ]
                                                ))) ?>"
                                                alt="<?= $this->e($item['image']->setting('title') ?? '') ?>">
                                            <img class="intro-slide__image"
                                                src="<?= $this->e($url($upload(
                                                    $item['image']->id(),
                                                    [ 'w' => 1300 ]
                                                ))) ?>"
                                                alt="<?= $this->e($item['image']->setting('title') ?? '') ?>">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        </div>
                        <nav class="carousel-mini-nav">
                        </nav>
                    </div>
                </div>
                <?php if (count($links)) : ?>
                    <div class="col-lg-4">
                        <div class="row g-3">
                            <?php foreach ($links as $link) : ?>
                                <div class="col-12">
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
                    </div>
                <?php endif ?>
            </div>
        </section>
    </div>
<?php endif ?>