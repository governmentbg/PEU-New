<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var ?\vakata\collection\Collection<int,\schema\SearchIndexEntity> $results
 * @var ?string $term
 * @var \webpublic\components\Pagination $pagination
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
        <?= $this->insert('site::breadcrumb', [ 'breadcrumb' => $page->breadcrumb(), 'title' => $page->title() ]) ?>
        <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
            <div class="widget-area">
                <?= $widget->render() ?>
            </div>
        <?php endforeach ?>
        <form action="<?= $this->e($url($page->url())) ?>" class="page-search">
            <div class="row g-3">
                <div class="col-lg-10 page-search__searchInput">
                    <label for="searchInput"><?= $this->e($intl('search.term')) ?></label>
                    <input id="searchInput" class="ms-1" type="search" name="term"
                        value="<?= $this->e($term ?? '') ?>"
                        placeholder="<?= $this->e($intl('search.placeholder')) ?>">
                </div>
                <div class="col-md-2 col-lg-2 page-search__submit">
                    <button class="u-btn u-btn--dark u-btn--s" type="submit">
                        <?= $this->e($intl('search.submit')) ?>
                    </button>
                </div>
            </div>
        </form>
        <?php if (isset($results)) : ?>
            <?php if (count($results)) : ?>
                <div class="row g-3">
                    <?php foreach ($results as $item) : ?>
                        <div class="col-12">
                            <a class="news-card" href="<?= $this->e($url($item->getUrl())) ?>">
                                <div class="news-card__data">
                                    <h3 class="news-card__title"><?= $this->e($item->getTitle()) ?></h3>
                                </div>
                            </a>
                        </div>
                    <?php endforeach ?>
                </div>
                <?= $this->insert('site::pagination', [ 'pagination' => $pagination ]) ?>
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