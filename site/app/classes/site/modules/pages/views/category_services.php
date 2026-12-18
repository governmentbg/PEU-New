<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var string $content
 * @var \vakata\intl\Intl $intl
 * @var callable $asset
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var string $subtitle
 * @var string $cspNonce
 * @var array<int,array{title:string,description:string,link:string}> $payments
 * @var callable $upload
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
                <ul class="u-list">
                    <?php foreach ($payments as $key => $v) : ?>
                    <li>
                        <li class="mb-3">
                            <?php if (empty($v['link'])) : ?>
                            <div class="u-link-cube mb-0">
                            <?php else : ?>
                            <a href="<?= $this->e($v['link']) ?>" class="u-link-cube mb-0">
                            <?php endif; ?>
                                <?= $this->e($v['title']) ?>
                            <?= empty($v['link']) ? '</div>' : '</a>' ?>
                            <?php if (!empty($v['description'])) : ?>
                            <small class="d-block ms-4">
                                <?= $this->e($v['description']) ?>
                            </small>
                            <?php endif; ?>
                        </li>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <aside class="col-lg-4">
                <div class="sidebar">
                    <div class="sidebar-element">
                        <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
                            <div class="widget-area mt-3">
                                <?= $widget->render() ?>
                            </div>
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
