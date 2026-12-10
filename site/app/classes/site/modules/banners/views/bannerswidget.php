<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Uri $url
 * @var \schema\BannersEntity $banners
 * @var ?string $title
 * @var \vakata\intl\Intl $intl
 * @var string $id
 * @var callable $upload
 */

$images = $banners->getImages();
?>

<?php if (count($images)) : ?>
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
                    aria-label="<?= $this->e($intl('site.previous')) ?>" title="<?= $this->e($intl('site.previous')) ?>"></button>
                <div class="banner-carousel">
                    <div class="banner-carousel__track">
                        <?php foreach ($images as $image) : ?>
                            <?php if ($img = $image->getFile()) : ?>
                                <a href="<?= $this->e($image->getUrl() ? $url($image->getUrl()) : '#') ?>"
                                    class="banner-carousel__item" aria-label="<?= $this->e($image->getTitle()) ?>" title="<?= $this->e($image->getTitle()) ?>">
                                    <img src="<?= $this->e($url($upload($img->id(), [ 'w' => 288, 'h' => 192 ]))) ?>"
                                        alt="" aria-hidden="true">
                                </a>
                            <?php endif ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button class="banner-carousel__next" id="<?= $this->e($id) ?>_next" class="carousel-btn"
                    aria-label="<?= $this->e($intl('site.next')) ?>" title="<?= $this->e($intl('site.next')) ?>"></button>
            </div>
        </section>
        <hr>
    </div>
<?php endif ?>