<?php

/**
 * @var \vakata\views\View $this
 * @var array<int,array{title:string,content:string}> $left_column
 * @var array<int,array{title:string,content:string}> $middle_column
 * @var array<int,array{title:string,content:string}> $right_column
 * @var ?string $big_button_title
 * @var ?string $big_button_url
 * @var ?string $left_column_url
 * @var ?string $left_column_title
 * @var ?string $middle_column_title
 * @var ?string $left_column_url
 * @var ?string $middle_column_url
 */
?>
<div class="bgrnd-black-50 py-5">
    <div class="container">
        <div class="row g-3 g-md-4">
            <div class="col-md-6 col-lg-4">
                <h2 class="section-title mb-3">
                    <?php if (!empty($left_column_url) ) : ?>
                    <a href="<?= $this->e($left_column_url) ?>">
                    <?php endif; ?>
                        <?= $this->e($left_column_title ?? "") ?>
                    <?php if (!empty($left_column_url) ) : ?></a><?php endif; ?>
                </h2>
                <?= $this->insert('site::u_link', ['rows' => $left_column]) ?>
            </div>
            <div class="col-md-6 col-lg-4">
                <h2 class="section-title mb-3">
                    <?php if (!empty($middle_column_url) ) : ?>
                    <a href="<?= $this->e($left_column_url) ?>">
                    <?php endif; ?>
                        <?= $this->e($middle_column_title ?? "") ?>
                    <?php if (!empty($middle_column_url) ) : ?></a><?php endif; ?>
                </h2>
                <?= $this->insert('site::u_link', ['rows' => $middle_column]) ?>
            </div>
            <div class="col-md-6 col-lg-4">
                <?php if (!empty($big_button_title) && !empty($big_button_url)) : ?>
                <a href="<?= $this->e($big_button_url) ?>" class="u-btn w-100 py-4 fw-bold">
                    <?= $this->e($big_button_title) ?>
                </a>
                <?php endif; ?>
                <?= $this->insert('site::u_link', ['rows' => $right_column]) ?>
            </div>
        </div>
    </div>
</div>