<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var ?array $results
 * @var array $params
 * @var ?\schema\CategoriesKeywordsEntity $keyword
 * @var array $urls
 */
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
<main>
    <div class="container">
        <?= $this->insert('site::breadcrumb', [
            'breadcrumb' => $page->breadcrumb(),
            'title' => is_null($keyword) ? $page->title()  : $intl('local_search.result_for', [ $keyword->title ])
        ]) ?>
        <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
            <div class="widget-area">
                <?= $widget->render() ?>
            </div>
        <?php endforeach ?>
        <form action="<?= $this->e($url($page->url())) ?>" class="page-search">
            <input type="hidden" name="keyword" value="<?= $keyword->keyword ?? 0 ?>" />
            <div class="row g-3">
                <div class="col-lg-4 page-search__searchInput">
                    <label for="searchInput"><?= $this->e($intl('filters.search.term')) ?></label>
                    <input id="searchInput" class="ms-1" type="search" name="term"
                        value="<?= $this->e($params['term'] ?? '') ?>"
                        placeholder="<?= $this->e($intl('filters.search.placeholder')) ?>">
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="dateFromInput page-search__dateInput">
                                <?= $this->e($intl('filters.search.start')) ?>
                            </label>
                            <input id="dateFromInput" class="data-format-input flatpickr-input" type="text" 
                                name="start"
                                placeholder="<?= $this->e($intl('filters.date.placeholder')) ?>"
                                value="<?= $this->e(isset($params['start']) && !empty($params['start'])
                                    ? date('d.m.Y', strtotime($params['start'] ?? 0) ?: 0) : '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="dateToInput page-search__dateInput">
                                <?= $this->e($intl('filters.search.end')) ?>
                            </label>
                            <input id="dateToInput" class="data-format-input flatpickr-input" type="text" name="end"
                                placeholder="<?= $this->e($intl('filters.date.placeholder')) ?>"
                                value="<?= $this->e(isset($params['end']) && !empty($params['start'])
                                    ? date('d.m.Y', strtotime($params['end'] ?? 0) ?: 0) : '') ?>">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-2 page-search__submit">
                    <button class="u-btn u-btn--dark u-btn--s" type="submit">
                        <?= $this->e($intl('filters.search.submit')) ?>
                    </button>
                </div>
            </div>
        </form>

        <?php if (isset($results)) : ?>
            <?php if (count($results)) : ?>
                <div class="row g-3">
                    <?php foreach ($results as $item) : ?>
                        <div class="col-12">
                            <?php if (isset($urls[$item['type']])) : ?>
                                <?php $prul = $item['type'] == 'page' ? $item['url'] : $page->language()->code()
                                    . '/' . $item['type'] . '/' . $item['id'] ?>
                                <a class="news-card" 
                                    href="<?= $this->e($url($prul)) ?>">
                            <?php else : ?>
                                <div class="news-card">
                            <?php endif ?>
                                <div class="news-card__data">
                                    <h2 class="news-card__title"><?= $this->e($item['name']) ?></h2>
                                    <p class="news-card__meta mb-0">
                                        <span>
                                            <?= $this->e($intl('local_search.category')) ?>
                                            <?= $this->e($intl("local_search.".$item['type'])) ?>
                                            <?php if (!is_null($item['date'])) : ?>
                                             / <?= $this->e($intl->date('d M Y', strtotime($item['date'] ?? 0) ?: 0)) ?>
                                            <?php endif; ?>
                                        </span>
                                    </p>
                                </div>
                            <?= isset($urls[$item['type']]) ? "</a>" : "</div>" ?>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php else : ?>
                <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
            <?php endif ?>
        <?php endif ?>
        <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
            <div class="widget-area">
                <?= $widget->render() ?>
            </div>
        <?php endforeach ?>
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