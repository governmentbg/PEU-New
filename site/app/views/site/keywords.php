<?php
/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \site\components\Page $page
 * @var string $action
 * @var array $keywords
 */
?>
<div class="widget-area my-4">
    <h3 class="widget-title">
        <?= $this->e($intl('page_navigation.tags')) ?>
    </h3>
    <ul class="u-list u-list--horizontal">
        <?php foreach ($keywords as $id => $v) : ?>
        <li>
            <a href="<?= $this->e($url(
                $page->language()->code() . '/local-search?keyword=' . $v->keyword
            )) ?>" class="u-tag u-tag--border">
                <?= $this->e($v->title) ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</div>
