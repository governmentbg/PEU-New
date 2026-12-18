<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\NewsEntity $news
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
                'title'         => $news->getTitle(),
                'subtitle'      => $news->getSubtitle()
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-<?= $this->e($news->getPrev() || $news->getNext() ? '8' : '12') ?>">
                <?= $this->insert(
                    'site::meta',
                    [
                        'created'   => $news->getDate(),
                        'updated'   => $news->getUpdated(),
                        'share'     => $page->url() . '/' . $news->getUrl()
                    ]
                ) ?>
                 <?= $this->insert('site::images', [ 'images' => $news->getImages() ]) ?>
                <?php if ($news->galleries) : ?>
                    <?= $this->insert('site::videos', [ 'videos' => $news->galleries->getVideos() ]) ?>
                <?php endif ?>
                <div class="page-content">
                    <?= $news->content ?>
                </div>
                <?= $this->insert('site::videos', [ 'videos' => $news->getVideos() ]) ?>
                <hr>
                <?= $this->insert('site::files', [ 'files' => $news->getFiles() ]) ?>
            </div>
            <?php if ($news->getPrev() || $news->getNext()) : ?>
                <aside class="col-lg-4">
                    <div class="sidebar">
                        <?php if ($item = $news->getPrev()) : ?>
                            <div class="sidebar-element">
                                <h2 class="widget-title"><?= $this->e($intl('news.prev')) ?></h2>
                                <a class="news-card" href="<?= $this->e($url($page->url() . '/' . $item->getUrl())) ?>">
                                    <div class="news-card__data">
                                        <h3 class="news-card__title"><?= $this->e($item->getTitle()) ?></h3>
                                        <p class="news-card__meta">
                                            <span><?= $this->e($intl->date('short', $item->getDate())) ?></span>
                                        </p>
                                    </div>
                                </a>
                            </div>
                        <?php endif ?>
                        <?php if ($item = $news->getNext()) : ?>
                            <div class="sidebar-element">
                                <h2 class="widget-title"><?= $this->e($intl('news.next')) ?></h2>
                                <a class="news-card" href="<?= $this->e($url($page->url() . '/' . $item->getUrl())) ?>">
                                    <div class="news-card__data">
                                        <h3 class="news-card__title"><?= $this->e($item->getTitle()) ?></h3>
                                        <p class="news-card__meta">
                                            <span><?= $this->e($intl->date('short', $item->getDate())) ?></span>
                                        </p>
                                    </div>
                                </a>
                            </div>
                        <?php endif ?>
                    </div>
                </aside>
            <?php endif ?>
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
            'title'     => htmlspecialchars_decode(strip_tags($news->getTitle())),
            'data'      => htmlspecialchars_decode(strip_tags($news->content)),
            'module'    => 'news',
            'id'        => $news->news,
            'fordate'   => $news->fordate
        ]); ?>
    </script>
<?php endif; ?>
