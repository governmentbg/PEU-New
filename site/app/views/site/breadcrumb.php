<?php
/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Menu $breadcrumb
 * @var ?string $title
 * @var ?string $subtitle
 */
?>
<div class="page-header">
    <?php if (count($breadcrumb)) : ?>
    <nav aria-label="breadcrumbs">
        <ol class="breadcrumbs">
            <?php foreach ($breadcrumb->getIterator() as $key => $item) : ?>
                <?php if ($key === $breadcrumb->count() - 1) : ?>
                    <li class="breadcrumbs__item active" aria-current="page">
                        <?= $this->e($item->text()); ?>
                    </li>
                <?php else : ?>
                    <li class="breadcrumbs__item">
                        <a href="<?= $this->e($url($item->url())); ?>"><?= $this->e($item->text()); ?></a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </nav>
    <?php endif; ?>
    <?php if (isset($title)) : ?>
        <h1 class="page-title mt-5"><?= $this->e($title) ?></h1>
    <?php endif ?>
    <?php if (isset($subtitle)) : ?>
        <p class="page-header__intro"><?= $this->e($subtitle) ?></p>
    <?php endif ?>
    <hr class="mt-3">
</div>