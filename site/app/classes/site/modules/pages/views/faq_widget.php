<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{title:string,description:string,url:string}> $faq
 * @var string $id
 * @var ?string $title
 */
?>
<?php if (count($faq)) : ?>
<div class="container ">
    <section class="py-5">
        <div class="row align-content-center mb-4">
            <div class="col-6">
                <h2 class="section-title"><?= $this->e($title ?? "") ?></h2>
            </div>
        </div>
        <div class="row g-3">
            <?php foreach ($faq as $row) : ?>
            <div class="col-md-6 col-lg-3">
                <?php if (!empty($row['url'])) : ?>
                    <a class="event-card" href="<?= $this->e($row['url']) ?>"> 
                <?php else : ?>
                    <div class="event-card">
                <?php endif; ?>
                    <h3 class="event-card__date">
                        <?= $this->e($row['title']) ?>
                    </h3>
                    <p class="event-card__description">
                        <?= $this->e($row['description']) ?>
                    </p>
                <?php if (!empty($row['url'])) : ?>
                    </a>
                <?php else : ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php endif ?>