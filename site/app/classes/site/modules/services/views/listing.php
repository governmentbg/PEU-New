<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \webpublic\components\Pagination $pagination
 * @var \vakata\collection\Collection<int,\schema\ServicesEntity> $services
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
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <?= $this->insert('site::breadcrumb', [ 'breadcrumb' => $page->breadcrumb(), 'title' => $page->title() ]) ?>
        <?php if (count($services)) : ?>
            <form action="<?= $this->e($url($page->url())) ?>" method="GET" class="page-search">
                <div class="row g-3">
                    <div class="col-lg-4 page-search__searchInput">
                        <label for="searchInput"><?= $this->e($intl('filters.search.term')) ?></label>
                        <input name="term" id="searchInput" type="search"
                            placeholder="<?= $this->e($intl('filters.search.placeholder')) ?>"
                            value="<?= $this->e($pagination->getParams()['term'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 col-lg-2 page-search__submit">
                        <button class="u-btn u-btn--dark u-btn--s" type="submit">
                            <?= $this->e($intl('filters.search.submit')) ?>
                        </button>
                    </div>
                </div>
            </form>
            <ul class="services-list">
                <?php foreach ($services as $item) : ?>
                    <li>
                        <div class="row">
                            <div class="col-md-3">
                                <?php if ($item->iisda) : ?>
                                    <h2 class="services-list__title">
                                        <?= $this->e($intl('services.identifier')) ?>: <?= $this->e($item->iisda) ?>
                                    </h2>
                                <?php endif ?>
                            </div>
                            <div class="col-md-9">
                                <?php if ($item->url) : ?>
                                    <a class="services-list__link" href="<?= $this->e($item->url) ?>" target="_blank"
                                        rel="norefferrer"><?= $this->e($item->name) ?></a>
                                <?php else : ?>
                                    <h4><?= $this->e($item->name) ?></h4>
                                <?php endif ?>
                                <p class="services-list__description"><?= $this->e($item->description) ?></p>
                                <?php if ($item->updated) : ?>
                                    <small>
                                        <?= $this->e($intl('services.updated')) ?>:
                                        <?= $this->e(date('d.m.Y', strtotime($item->updated))) ?>
                                    </small>
                                <?php endif ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach ?>
            </ul>
            <?= $this->insert('site::pagination', [ 'pagination' => $pagination ]) ?>
        <?php else : ?>
            <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
        <?php endif ?>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
</main>

<?= $this->insert(
    'site::footer',
    [
        'bottomMenu' => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenu' => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'       => $page
    ]
) ?>