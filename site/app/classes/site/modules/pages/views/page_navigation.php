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
 * @var string $before_sections
 * @var string $video_link
 * @var string $video_text
 * @var string $document_title
 * @var string $cspNonce
 * @var array<int,array{title:string,description:string}> $contents
 * @var array $keywords
 * @var array $documents
 * @var callable $upload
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
            <div class="col-lg-8">
                <?= $before_sections ?>
                <?php if (!empty($video_text) || !empty($video_link)) : ?>
                <div class="page-widget">
                    <?php if (!empty($video_text)) : ?>
                    <p><?= $this->e($video_text) ?></p>
                    <?php endif; ?>
                    <div class="page-video">
                        <video id="my-video" class="video-js" aria-describedby="videoDescription" 
                            controls preload="auto" poster="" 
                            data-setup='{ "techOrder": ["youtube"], "sources": [{ "type": "video/youtube", 
                            "src": "<?= $this->e($video_link) ?>"}], 
                            "youtube": { "customVars": { "wmode": "transparent" } } }'>
                            <p class="vjs-no-js">
                                To view this video please enable JavaScript, and consider upgrading to 
                                a web browser that
                                <a href="https://videojs.com/html5-video-support/" target="_blank">
                                    supports HTML5 video
                                </a>
                            </p>
                        </video>
                    </div>
                    <hr>
                </div>
                <?php endif; ?>
                <?php foreach ($contents as $key => $c) : ?>
                <section id="section-<?= $this->e((string)$key) ?>" class="page-content">
                    <h2><?= $this->e($c['title']) ?></h2>
                    <?= $c['description'] ?>
                    <?php if (isset($c['video_link']) && !empty($c['video_link'])) : ?>
                        <div class="page-video">
                            <video class="video-js" aria-describedby="videoDescription" 
                                controls preload="auto" poster="" 
                                data-setup='{ "techOrder": ["youtube"], "sources": [{ "type": "video/youtube", 
                                "src": "<?= $this->e($c['video_link']) ?>"}], 
                                "youtube": { "customVars": { "wmode": "transparent" } } }'>
                                <p class="vjs-no-js">
                                    To view this video please enable JavaScript, and consider upgrading to 
                                    a web browser that
                                    <a href="https://videojs.com/html5-video-support/" target="_blank">
                                        supports HTML5 video
                                    </a>
                                </p>
                            </video>
                        </div>
                    <?php endif; ?>
                    <hr>
                </section>
                <?php endforeach; ?>
                <?php if ($documents) : ?>
                    <section class="page-content">
                    <div class="widget-area">
                        <h2 class="widget-title">
                            <?= $this->e( !empty($document_title) 
                                ? $document_title
                                : $intl('page_navigation.document_samples'))
                            ?>
                        </h2>
                        <div class="documents-container">
                            <ul class="document-list">
                                <?php foreach ($documents as $d) : ?>
                                    <?php foreach ($d->getFiles() as $file) : ?>
                                    <li>
                                        <a class="document" href="<?= $this->e($url($upload($file->id()))) ?>">
                                            <?= $this->e($file->setting('name') ?? $d->title) ?>
                                            <span>
                                                <?= $this->e($file->ext()) ?>, 
                                                <?= $this->e(round($file->size() / 1024, 2) . ' KB') ?>, 
                                                <?= $this->e(date('d.m.Y', $file->uploaded())) ?>
                                            </span>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </section>
                <?php endif; ?>
                <?php if ($keywords) : ?>
                <hr>
                    <?= $this->insert("site::keywords", [
                    'page' => $page,
                    'keywords' => $keywords,
                ]) ?>
                <?php endif; ?>
            </div>
            <aside class="col-lg-4">
                <div class="sidebar">
                    <div class="sidebar-element">
                        <h2 class="widget-title">
                            <?= $this->e($intl('page_navigation.contents')) ?>
                        </h2>
                        <ul class="sidebar-index">
                            <?php foreach ($contents as $key => $v) : ?>
                            <li>
                                <a href="#section-<?= $this->e((string)$key) ?>">
                                    <?= $this->e($v['title']) ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
                        <?= $widget->render() ?>
                    <?php endforeach ?>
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

<?php $this->start('scripts') ?>
<script nonce="<?= $this->e($cspNonce) ?>" 
    src="<?= $this->e($asset('assets/scripts/video.min.js')) ?>"></script>
<script nonce="<?= $this->e($cspNonce) ?>"
    src="<?= $this->e($asset('assets/scripts/youtube.js')) ?>"></script>
<?php $this->stop(); ?>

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