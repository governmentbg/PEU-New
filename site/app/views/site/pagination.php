<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Pagination $pagination
 */
?>
<?php
$params = $pagination->getParams();
$path = ltrim($pagination->getPath(), '/');
?>

<div class="d-dlex w-100 my-5">
    <nav class="pagination" aria-label="<?= $this->e($intl('site.pagination')) ?>">
        <ul class="pagination__list">
            <?php if ($pagination->hasFirst()) : ?>
                <li>
                    <a href="<?= $this->e($url($path, array_merge($params, [ 'p' => $pagination->getFirst() ]))); ?>"
                        class="pagination__link pagination__link--first disabled">
                        <span class="visually-hidden"><?= $this->e($intl('pagination.first')) ?></span>
                    </a>
                </li>
            <?php endif; ?>
            <?php if ($pagination->hasPrev()) : ?>
                <li>
                    <a href="<?= $this->e($url($path, array_merge($params, [ 'p' => $pagination->getPrev() ]))); ?>"
                        class="pagination__link pagination__link--prev">
                        <span class="visually-hidden"><?= $this->e($intl('pagination.prev')) ?></span>
                    </a>
                </li>
            <?php endif; ?>
            <?php foreach ($pagination as $item) : ?>
                <li>
                    <a class="pagination__link<?= $item === $pagination -> getCurrentPage() ? ' active' : ''; ?> "
                    href="<?= $this->e($url($path, array_merge($params, [ 'p' => $item ]))); ?>">
                        <?= $this->e((string) $item);?>
                    </a>
                </li>
            <?php endforeach; ?>
            <?php if ($pagination->hasNext()) : ?>
                <li>
                    <a class="pagination__link pagination__link--next"
                        href="<?= $this->e($url($path, array_merge($params, [ 'p' => $pagination->getNext()]))); ?>">
                        <span class="visually-hidden"><?= $this->e($intl('pagination.next')) ?></span>
                    </a>
                </li>
            <?php endif; ?>
            <?php if ($pagination->hasLast()) : ?>
                <li>
                    <a class="pagination__link pagination__link--last"
                        href="<?= $this->e($url($path, array_merge($params, [ 'p' => $pagination->getLast() ]))); ?>">
                        <span class="visually-hidden"><?= $this->e($intl('pagination.last')) ?></span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>