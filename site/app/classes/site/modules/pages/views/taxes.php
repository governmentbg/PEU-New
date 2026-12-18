<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var callable $asset
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var string $subtitle
 * @var string $cspNonce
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
            'title'      => $page->title(),
            'subtitle'   => $subtitle
            ])
?>
        <div class="row">
            <div class="col-lg-8">
                <div class="row g-3 g-md-4">
                <?php foreach ($widgets['main'] ?? [] as $widget) : ?>
                    <?= $widget->render() ?>
                <?php endforeach ?>
                </div>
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