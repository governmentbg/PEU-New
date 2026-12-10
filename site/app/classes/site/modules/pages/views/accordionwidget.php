<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{title:string,content:string}> $accordion
 * @var string $id
 * @var ?string $title
 */
?>
<?php if (count($accordion)) : ?>
    <div class="container">
        <div class="widget-area mt-3">
            <?php if (isset($title)) : ?>
                <h2 class="widget-title"><?= $this->e($title) ?></h2>
            <?php endif ?>
            <div class="accordion" id="<?= $this->e($id) ?>">
                <?php foreach ($accordion as $key => $item) :  ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#<?= $this->e($id . '_item_' . $key) ?>" aria-expanded="false"
                                aria-controls="<?= $this->e($id . '_item_' . $key) ?>">
                                <?= $this->e($item['title']) ?>
                            </button>
                        </h2>
                        <div id="<?= $this->e($id . '_item_' . $key) ?>" class="accordion-collapse collapse"
                            data-bs-parent="#<?= $this->e($id) ?>">
                            <div class="accordion-body">
                                <?= $item['content'] ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
<?php endif ?>