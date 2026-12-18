<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var array $contacts
 * @var string $cspNonce
 * @var string $subtitle
 * @var bool $cli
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
        <?= $this->insert('site::breadcrumb', [
                'breadcrumb' => $page->breadcrumb(),
                'title' => $page->title(),
                'subtitle' => $subtitle
            ])
?>

        <div class="row">
            <div class="col-lg-8"> 
        <?php if (count($contacts)) : ?>
                <div class="page-search">
                    <div class="row g-3">
                        <div class="col-lg-9 page-search__searchInput">
                            <label for="searchInput"><?= $this->e($intl('contacts.search')) ?></label>
                            <input id="searchInput" class="" type="search" 
                                placeholder="<?= $this->e($intl('contacts.search_by_word')) ?>">
                        </div>
                    </div>
                </div>

                <ul class="filter-list u-list row g-3 bgrnd-db-50 p-3">
                <?php foreach ($contacts as $item) : ?>
                    <li class="col-md-6 col-lg-4 my-0">
                        <a href="<?= $this->e($url($page->url() . '/' . $item['town'])) ?>" 
                            class="u-link-cube d-inline-flex">
                            <?= $this->e($item['name']) ?>
                        </a>
                    </li>
                <?php endforeach ?>
                </ul>
            </div>
            <aside class="col-lg-4">
                <div class="sidebar">
                    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
                        <?= $widget->render() ?>
                    <?php endforeach ?>
                </div>
            </aside>
        <?php else : ?>
            <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
        <?php endif ?>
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

<?php if ($cli) : ?>
    <script type="index/json">
        <?= json_encode([
            'title'     => htmlspecialchars_decode(strip_tags($page->title())),
            'module'    => 'contacts',
            'id'        => $page->id(),
            'page'      => $page->url()
        ]); ?>
    </script>
<?php endif; ?>