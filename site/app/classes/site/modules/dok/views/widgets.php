<?php

/**
 * @var \vakata\collection\Collection<int, mixed> $doks
 * @var \vakata\views\View $this
 * @var string $title
 * @var string $link
 * @var string $link_text
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array $regulations
 * @var string $lang
 */

use site\helpers\MyCollection;

?>
<div class="bgrnd-db-100 mt-0 py-5">
    <div class="container">
        <div class="row align-content-center">
            <div class="col-6">
                <h2 class="section-title mb-4"><?= $this->e($title); ?></h2>
            </div>
            <div class="col-auto ms-auto">
                <a class="u-btn u-btn--dark u-btn--s u-btn--right" href="<?= $this->e($link); ?>">
                    <?= $this->e($link_text); ?>
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 px-lg-0">
                <div class="multiselect mb-5 ">

                    <button class="multiselect__toggle" id="multiselectDropDownBtn" aria-expanded="false" 
                        type="button" data-bs-auto-close="true">
                        <span><?= $this->e($intl('dokcalendar.choose_docregulation')) ?></span>
                        <span class="ms-2 text-dark" aria-hidden="true"></span>
                    </button>

                    <div class="multiselect__counter d-flex align-items-center">
                        <div class="counter-badge d-none id-counter-wrapper" id="accessible-counter-region" 
                            aria-live="polite" aria-atomic="true">
                            <span class="visually-hidden">
                                <?= $this->e($intl('dokcalendar.selected_filters')) ?>:
                            </span>
                            <span id="multiselectCount">0</span>
                            <button class="multiselect__clear" id="multiselectClear" 
                                aria-label="<?= $this->e($intl('dokcalendar.clear_all_selected_filters')) ?>">✕
                            </button>
                        </div>
                    </div>
                    <form class="multiselect__menu" aria-labelledby="multiselectDropDownBtn">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="multiselectAll" 
                                        data-target-id="0">
                                    <label class="form-check-label fw-bold" for="multiselectAll">
                                        <?= $this->e($intl('dokcalendar.select_all_docregulation')) ?>
                                    </label>
                                </div>
                            </div>

                            <?php foreach ($regulations as $id => $name) : ?>
                            <div class="col-lg-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input multiselect-checkbox" 
                                        value="<?= $this->e((string)$id) ?>"
                                        type="checkbox" id="act<?=  $this->e((string)$id) ?>">
                                    <label class="form-check-label" for="act<?=  $this->e((string)$id) ?>">
                                        <?= $this->e($name) ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php foreach ($doks as $regulation => $v) : ?>
        <div class="multiselect-result mb-5" data-group="act<?= $this->e((string)$regulation) ?>">
            <h3 class="section-title fs-5 mb-3">
                <?= $this->e($regulations[$regulation] ?? "") ?>
            </h3>
            <div class="row g-3 g-md-4">
                <?php foreach ($v as $date => $item) : ?>
                <div class="col-12 bgrnd-db-50 p-3">
                    <div class="row g-3 mb-3">
                        <div class="col-auto">
                            <span class="u-tag u-tag--blue">
                                <?= $this->e(date('d.m.Y', strtotime($date) ?: 0)) ?>
                            </span>
                        </div>
                        <div class="col-auto ms-auto">
                            <?php foreach (MyCollection::keywords($item) as $k) : ?>
                            <a href="<?= $this->e($url($lang . '/local-search?keyword=' . $k['keyword'])) ?>" 
                                class="u-tag u-tag--light ms-2">
                                <?= $this->e($k['title']) ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <ul class="u-list my-2">
                        <?php foreach ($item as $row) : ?>
                        <li>
                            <a href="<?= $this->e($url($link . '/' . $row->calendar)) ?>" class="u-link-cube fs-6">
                                <?= $this->e($row->name) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>