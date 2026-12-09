<?php

/**
 * @var \vakata\views\View $this
 * @var array<\vakata\files\File> $images
 * @var ?string $title
 * @var string $alt
 */
?>

<?php if (count($images)) : ?>
    <div class="container">
        <section class="py-3">
            <?php if (isset($title)) : ?>
                <h2 class="section-title my-3"><?= $this->e($title) ?></h2>
            <?php endif ?>
            <?= $this->insert(
                'site::images',
                [
                    'images'    => $images,
                    'alt'       => $title ?? $alt
                ]
            ) ?>
        </section>
    </div>
<?php endif ?>