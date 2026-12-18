<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\GalleriesEntity $gallery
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
        <?= $this->insert(
            'site::breadcrumb',
            [
                'breadcrumb'    => $page->breadcrumb(),
                'title'         => $gallery->getTitle()
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-12">
                <?= $this->insert(
                    'site::meta',
                    [
                        'created'   => $gallery->getCreated(),
                        'updated'   => $gallery->getUpdated(),
                        'share'     => $page->url() . '/' . $gallery->getUrl()
                    ]
                ) ?>
                <?= $this->insert('site::images', [ 'images' => $gallery->getImages() ]) ?>
                <div class="page-content">
                    <?= $gallery->content ?>
                </div>
                <?= $this->insert('site::videos', [ 'videos' => $gallery->getVideos() ]) ?>
            </div>
        </div>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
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
            'title'     => htmlspecialchars_decode(strip_tags($gallery->getTitle())),
            'data'      => htmlspecialchars_decode(strip_tags($gallery->content)),
            'module'    => 'galleries',
            'id'        => $gallery->gallery,
            'fordate'   => $gallery->fordate
        ]); ?>
    </script>
<?php endif; ?>