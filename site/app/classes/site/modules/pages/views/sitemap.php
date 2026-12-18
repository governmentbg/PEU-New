<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var ?\webpublic\components\Menu $menu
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
            <?= $widget->render() ?>
        <?php endforeach ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="sidebar sitemap">
                    <?= $this->insert('site::sidebar', [ 'menu' => $menu, 'expanded' => true ]) ?>
                </div>
            </div>
        </div>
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