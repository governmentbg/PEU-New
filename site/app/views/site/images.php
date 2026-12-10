<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Uri $url
 * @var callable $upload
 * @var callable $asset
 * @var array<\vakata\files\File> $images
 * @var \vakata\intl\Intl $intl
 */
?>
<?php if (count($images)) : ?>
    <div class="widget-area">
        <div class="page-gallery">
            <div class="page-gallery__leading">
                <img id="largeImage" src="<?= $this->e($url($upload($images[0]->id(), [ 'w' => 900 ]))) ?>"
                    alt="<?= $this->e($images[0]->setting('title') ?? '') ?>">
                <div class="page-gallery__navigation">
                    <button class="page-gallery__navigation__prev" id="prevBtn"
                        aria-label="<?= $this->e($intl('site.previous')) ?>">
                    </button>
                    <button class="page-gallery__navigation__next" id="nextBtn"
                        aria-label="<?= $this->e($intl('site.next')) ?>">
                    </button>
                </div>
            </div>
            <div class="page-gallery__thumbs">
                <?php foreach ($images as $key => $image) : ?>
                    <a type="button" class="page-gallery__thumb">
                        <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 900 ]))) ?>"
                            alt="<?= $this->e($image->setting('title') ?? '') ?>"
                            title="<?= $this->e($image->setting('title') ?? '') ?>"
                            data-index="<?= $this->e((string) $key) ?>">
                    </a>
                <?php endforeach ?>
            </div>
        </div>
    </div>
<?php endif ?>