<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var string $content
 * @var \vakata\intl\Intl $intl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var ?\webpublic\components\Menu $sideMenu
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
        <div class="row">
            <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
                <div class="widget-area">
                    <?= $widget->render() ?>
                </div>
            <?php endforeach ?>
            <div class="col-lg-<?= $this->e(isset($sideMenu) && count($sideMenu) ? '8' : '12' ) ?>">
                <?= $this->insert(
                    'site::meta',
                    [
                        'share'     => $page->url()
                    ]
                ) ?>
                <div class="page-content"><?= $content; ?></div>
                <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
                    <div class="widget-area">
                        <?= $widget->render() ?>
                    </div>
                <?php endforeach ?>
            </div>
            <?php if (isset($sideMenu) && count($sideMenu)) : ?>
                <aside class="col-lg-4">
                    <div class="sidebar">
                        <div class="sidebar-element">
                            <?= $this->insert('site::sidebar', [ 'menu' => $sideMenu, 'active' => $page->url() ]) ?>
                        </div>
                    </div>
                </aside>
            <?php endif ?>
        </div>
    </div>
</main>

<?= $this->insert(
    'site::footer',
    [
        'bottomMenu' => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenu' => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'       => $page
    ]
) ?>