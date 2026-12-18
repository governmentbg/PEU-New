<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Uri $url
 * @var array<int,array{title:string,url:?string,image:\vakata\files\File}> $banners
 * @var ?string $title
 * @var \vakata\intl\Intl $intl
 * @var string $id
 * @var callable $upload
 */
?>

<div class="container">
    <section class="py-3">
        <?php if (isset($title)) : ?>
            <div class="row align-content-center">
                <div class="col-6">
                    <h2 class="section-title"><?= $this->e($title) ?></h2>
                </div>
            </div>
        <?php endif ?>
        <div class="banner-carousel__container">
            <button class="banner-carousel__prev" id="<?= $this->e($id) ?>_prev" 
                aria-label="<?= $this->e($intl('предишна стъпка')) ?>"
                title="<?= $this->e($intl('назад')) ?>"></button>
            <div class="banner-carousel">
                <div class="banner-carousel__track">
                    <?php foreach ($banners as $banner) : ?>
                        <a href="<?= $this->e($banner['url'] ? $url($banner['url']) : '#') ?>"
                            class="banner-carousel__item" title="<?= $this->e($banner['title']) ?>">
                            <img src="<?= $this->e($url($upload(
                                $banner['image']->id(),
                                [ 'w' => 288, 'h' => 192 ]
                            ))) ?>"
                                alt="<?= $this->e($banner['title']) ?>">
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <button class="banner-carousel__next" id="<?= $this->e($id) ?>_next" class="carousel-btn"
                aria-label="<?= $this->e($intl('следваща стъпка')) ?>"
                title="<?= $this->e($intl('напред')) ?>"></button>
        </div>
    </section>
    <hr>
</div>