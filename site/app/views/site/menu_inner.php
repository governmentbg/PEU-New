<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\MenuItem $menu
 * @var \vakata\http\Uri $url
 * @var \vakata\intl\Intl $intl
 */
?>
<div class="toggler__wrapper">
    <a href="<?= $this->e($url($menu->url())) ?>" class="main-nav__link">
        <?= $this->e($menu->text()) ?>
    </a>
    <button class="sub-nav__toggler toggler-btn" aria-expanded="false"
        title="<?= $this->e($intl("header.menu.next")) ?>"
        aria-label="<?= $this->e($menu->text()) ?>"></button>
</div>
<div class="sub-nav">
    <button class="back-btn" aria-expanded="false" aria-label="<?= $this->e($menu->text()) ?>">
        <?= $this->e($menu->text()) ?>
    </button>
    <ul class="sub-nav__list">
        <?php foreach ($menu->children() as $item) : ?>
            <li class="sub-nav__item">
                <?php if ($item->hasChildren()) : ?>
                    <?= $this->insert('site::menu_inner', [ 'menu' => $item ]) ?>
                <?php else : ?>
                    <a href="<?= $this->e($url($item->url())) ?>" class="sub-nav__link">
                        <?= $this->e($item->text()) ?>
                    </a>
                <?php endif ?>
            </li>
        <?php endforeach ?>
    </ul>
</div>