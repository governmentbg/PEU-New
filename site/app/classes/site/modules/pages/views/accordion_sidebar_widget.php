<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{title:string,description:string,url:string}> $accordion
 * @var string $id
 * @var boolean $showDescription
 * @var ?string $title
 */
?>
<div class="sidebar-element">
    <div class="accordion">
    <?php if (count($accordion)) : ?>
        <?php if ($showDescription) : ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#<?= $this->e($id) ?>" aria-expanded="false" aria-controls="<?= $this->e($id) ?>">
                        <?= $this->e($title ?? "") ?>
                    </button>
                </h2>
                <div id="<?= $this->e($id) ?>" class="accordion-collapse collapse" data-bs-parent="<?= $this->e($id) ?>">
                    <div class="accordion-body">
                        <?php foreach ($accordion as $a) : ?>
                            <?php if (empty($a['url'])) : ?>
                            <div class="event-card">
                            <?php else : ?>
                            <a href="<?= $this->e($a['url']) ?>" class="event-card">
                            <?php endif; ?>
                            <h3 class="event-card__title">
                                <?= $this->e($a['title']) ?>
                            </h3>
                            <p class="event-card__description">
                                <?= $this->e($a['description']) ?>
                            </p>
                            <?= empty($a['url']) ? "</div>" : "</a>" ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php else : ?>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#<?= $this->e($id) ?>" aria-expanded="false" aria-controls="<?= $this->e($id) ?>">
                    <?= $this->e($title ?? "") ?>
                </button>
            </h2>
            <div id="<?= $this->e($id) ?>" class="accordion-collapse collapse" data-bs-parent="<?= $this->e($id) ?>">
                <div class="accordion-body">
                    <ul class="sidebar__list">
                        <?php foreach ($accordion as $a) : ?>
                        <li class="sidebar__item">
                            <?php if (empty($a['url'])) : ?>
                                <div class="sidebar__link">
                            <?php else : ?>
                                <a href="<?= $this->e($a['url']) ?>" class="sidebar__link">
                            <?php endif; ?>
                                <?= $this->e($a['title']) ?>
                            <?= empty($a['url']) ? "</div>" : "</a>" ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>
    <?php endif ?>
    </div>
</div>