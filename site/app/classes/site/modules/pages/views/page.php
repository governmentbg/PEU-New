<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var string $subtitle
 * @var string $content
 * @var \vakata\intl\Intl $intl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var ?\webpublic\components\Menu $sideMenu
 * @var array $keywords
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
    <div class="container">
        <?= $this->insert('site::breadcrumb', [ 
            'breadcrumb' => $page->breadcrumb(), 
            'title'      => $page->title(),
            'subtitle'   => $subtitle
        ]) ?>
        <div class="row">
            <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
                <div class="widget-area">
                    <?= $widget->render() ?>
                </div>
            <?php endforeach ?>
            <div class="col-lg-<?= (isset($sideMenu) && count($sideMenu)) || count($widgets['after-main']) ? "8": "12" ?>">
                <?= $this->insert(
                    'site::meta',
                    [
                        'share'     => $page->url()
                    ]
                ) ?>
                <div class="page-content"><?= $content; ?></div>
                <?php if ($keywords) : ?>
                <hr>
                    <?= $this->insert("site::keywords", [
                    'page' => $page,
                    'keywords' => $keywords,
                ]) ?>
                <?php endif; ?>
            </div>
            <?php if ((isset($sideMenu) && count($sideMenu)) || count($widgets['after-main'])) : ?>
            <aside class="col-lg-4">
                <div class="sidebar">
                    <?php if (isset($sideMenu) && count($sideMenu)) : ?>
                    <div class="sidebar-element">
                        <?= $this->insert('site::sidebar', [ 'menu' => $sideMenu, 'active' => $page->url() ]) ?>
                    </div>
                    <?php endif ?>
                    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
                        <?= $widget->render() ?>
                    <?php endforeach ?>
                </div>
            </aside>
            <?php endif; ?>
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
            'data'      => htmlspecialchars_decode(strip_tags($content)),
            'id'        => $page->id(),
            'page'      => $page->url()
        ]); ?>
    </script>
<?php endif; ?>