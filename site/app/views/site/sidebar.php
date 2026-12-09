<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Menu $menu
 * @var \vakata\http\Uri $url
 * @var ?string $active
 * @var ?bool $expanded
 */
?>
<?php $expanded = $expanded ?? false; ?>
<nav class="sidebar__nav">
    <ul class="sidebar__list">
        <?php foreach ($menu as $item) : ?>
            <li class="sidebar__item">
                <a href="<?= $this->e($url($item->url())) ?>" class="sidebar__link">
                    <?= $this->e($item->text()) ?>
                </a>
                <?php if ($item->hasChildren()) : ?>
                    <?= $this->insert(
                        'site::sidebar_inner',
                        [ 'menu' => $item->children(), 'active' => $active ?? null, 'expanded' => $expanded ]
                    ) ?>
                <?php endif ?>
            </li>
        <?php endforeach ?>
    </ul>
</nav>