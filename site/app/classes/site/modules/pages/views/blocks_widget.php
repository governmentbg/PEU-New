<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{title:string,description:string,url:string}> $blocks
 * @var string $id
 */
?>
<?php if (count($blocks)) : ?>
<div class="container ">
    <div class="section py-5">
        <div class="row g-3">
            <?php foreach ($blocks as $row) : ?>
            <div class="col-md-6 col-lg-4">
                <?php if (!empty($row['url'])) : ?>
                <a class="service-card flex-column align-items-start mb-3" href="<?= $this->e($row['url']) ?>">
                <?php else : ?>
                <div  class="service-card flex-column align-items-start mb-3">
                <?php endif; ?>
                    <p class="service-card__name my-0"><?= $this->e($row['title']) ?></p>
                    <p class="service-card__descr my-0"><?= $this->e($row['description']) ?></p>
                <?php if (!empty($row['url'])) : ?>
                </a>
                <?php else : ?>
                </div> 
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif ?>