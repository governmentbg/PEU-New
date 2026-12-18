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
<button class="sidebar__toggle" aria-expanded="<?= $this->e($expanded ? 'true' : 'false') ?>" 
    aria-label="Разшири / затвори подменю">
</button>
<ul>
    <?php foreach ($menu as $item) : ?>
        <li>
            <a href="<?= $this->e($url($item->url())) ?>"
                <?php if (isset($active) && trim($item->url(), '/') === trim($active, '/')) : ?>
                    class="active"
                <?php endif ?>
            >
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