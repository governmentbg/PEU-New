<?php

/**
 * @var \vakata\views\View $this
 * @var string $title
 * @var string $link
 * @var string $description
 */
?>
<div class="sidebar-element">
    <div class="sidebar-block sidebar-block--bckgrnd">
        <h2 class="sidebar-block__title">
            <?php if (!empty($link)) :
                ?> <a href="<?= $this->e($link); ?>"><?php
            endif; ?>
                <?= $this->e($title); ?>
            <?php if (!empty($link)) :
                ?></a><?php
            endif; ?>
        </h2>
        <div class="sidebar-block__content">
            <?= $description; ?>
        </div>
    </div>
</div>