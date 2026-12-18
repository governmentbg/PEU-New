<?php

/**
 * @var \vakata\collection\Collection<int, mixed> $doks
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var callable $asset
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var array $regulations
 * @var \webpublic\components\Pagination $pagination
 * @var string $cspNonce
 * @var string $subtitle
 * @var string $firstYear
 * @var string $currentYear
 * @var string $currentMonth
 * @var array $selectedRegulations
 */

use site\helpers\MyCollection;

?>
<?php
$this->layout(
    'site::html',
    [ 'title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss') ]
)
?>
<h1 class="visually-hidden"><?= $this->e($page->title()) ?></h1>
<?= $this->insert(
    'site::header',
    [
        'menu'      => $page->menu(),
        'title'     => $page->site()->name(),
        'homepage'  => $page->site()->getHomepage($page->language()->lang()),
        'page'      => $page
    ]
) ?>
<?php $hasSidebar = isset($widgets['sidebar']) && count($widgets['sidebar']); ?>
<main>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <?= $this->insert('site::breadcrumb', [
                'breadcrumb' => $page->breadcrumb(),
                'title' => $page->title(),
                'subtitle' => $subtitle
            ])
        ?>

        <?php if ($hasSidebar) : ?>
            <div class="row g-3">
                <div class="col-lg-8">
        <?php endif; ?>

        <form action="<?= $this->e($url($page->url())) ?>" method="GET" 
            class="bgrnd-db-100 mt-0 py-3 px-3 mb-5" id="calendar">
            <div class="row g-3">
                <div class="col-lg-12">
                    <div class="multiselect">
                        <span class="label"><?= $this->e($intl('dokcalendar.docregulation')) ?></span>
                        <button class="multiselect__toggle" id="multiselectDropDownBtn" 
                            aria-expanded="false" type="button">
                            <span><?= $this->e($intl('dokcalendar.choose_docregulation')) ?></span>
                            <span class="ms-2 text-dark" aria-hidden="true"></span>
                        </button>
                        <div class="multiselect__counter d-flex align-items-center">
                            <div class="counter-badge d-none id-counter-wrapper" 
                                id="accessible-counter-region" aria-live="polite" aria-atomic="true">
                                <span class="visually-hidden">
                                    <?= $this->e($intl('dokcalendar.selected_filters')) ?>: 
                                </span>
                                <span id="multiselectCount">0</span>
                                <button class="multiselect__clear" id="multiselectClear" 
                                    aria-label="<?= $this->e($intl('dokcalendar.clear_all_selected_filters')) ?>">
                                    ✕
                                </button>
                            </div>
                        </div>
                        <div class="multiselect__menu" aria-labelledby="multiselectDropDownBtn">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="multiselectAll">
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
                                            name="regulations[]" 
                                            <?= in_array($id, $selectedRegulations) ? "checked" : "" ?>
                                            type="checkbox" id="act<?=  $this->e((string)$id) ?>">
                                        <label class="form-check-label" for="act<?=  $this->e((string)$id) ?>">
                                            <?= $this->e($name) ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label for="period"><?= $this->e($intl('dokcalendar.period')) ?></label>
                    <select name="year" id="period">
                        <?php for ($i = $firstYear; $i <= date('Y'); $i++) : ?>
                        <option value="<?= $this->e(sprintf('%02d', $i)) ?>" name="<?= $i ?>"
                            <?= $i == $currentYear ? 'selected="selected"' : "" ?>>
                            <?= $i ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label for="months"><?= $this->e($intl('dokcalendar.months')) ?></label>
                    <select name="month" id="months">
                        <?php for ($i = 1; $i <= 12; $i++) : ?>
                        <option value="<?= $i ?>"
                            <?= $i == $currentMonth ? 'selected="selected"' : "" ?>>
                            <?= $intl('_locale.months.long.' . $i) ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-6 col-lg-2 page-search__submit">
                    <button class="u-btn u-btn--dark u-btn--s" type="submit">
                        <?= $this->e($intl('filters.search.submit')) ?>
                    </button>
                </div>
            </div>
        </form>
        <div class="multiselect-results mb-5">
            <?php if (count($doks)) : ?>
                <?php foreach ($doks as $regulation => $v) : ?>
            <h2 class="section-title">
                    <?= $this->e($regulations[$regulation] ?? "") ?>
            </h2>
            <div class="row g-3 g-md-4 m-0 mb-5">
                    <?php foreach ($v ?? [] as $date => $item) : ?>
                <div class="col-12 bgrnd-db-50 p-3">
                    <div class="row g-3 mb-3">
                        <div class="col-auto">
                            <span class="u-tag u-tag--blue">
                                <?= $this->e(date('d.m.Y', strtotime($date) ?: 0)) ?>
                            </span>
                        </div>
                        <div class="col-auto ms-auto">
                            <?php foreach (MyCollection::keywords($item) as $k) : ?>
                            <a href="<?= $this->e($url(
                                $page->language()->code() . '/local-search?keyword=' . $k['keyword']
                            )) ?>" 
                                class="u-tag u-tag--light ms-2">
                                <?= $this->e($k['title']) ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <ul class="u-list my-2">
                        <?php foreach ($item as $row) : ?>
                        <li>
                            <a href="<?= $this->e($url($page->url() . '/' . $row->calendar)) ?>" 
                                class="u-link-cube fs-6">
                                <?= $this->e($row->name) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                    <?php endforeach; ?>
            </div>
                <?php endforeach; ?>
                <?= $this->insert('site::pagination', [ 'pagination' => $pagination ]) ?>
            <?php else : ?>
                <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
            <?php endif ?>
         
        </div>

         <?php if ($hasSidebar) : ?>
                </div>
                <aside class="col-lg-4">
                    <div class="sidebar">
                        <div class="sidebar-element">
                            <?php foreach ($widgets['sidebar'] ?? [] as $widget) : ?>
                                <?= $widget->render() ?>
                            <?php endforeach ?>
                        </div>
                    </div>
                </aside>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-12">
                <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
                    <?= $widget->render() ?>
                <?php endforeach ?>
            </div>
        </div>

    </div>
   
</main>

<?= $this->insert(
    'site::footer',
    [
        'bottomMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenuTop' => $page->site()->getMenuByName($page->language()->lang(), 'footer_menu_top'),
        'footerMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'          => $page
    ]
) ?>