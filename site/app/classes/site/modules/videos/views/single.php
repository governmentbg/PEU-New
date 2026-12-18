<?php

/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\VideosEntity $video
 * @var bool $cli
 * @var string $cspNonce
 */

use vakata\files\File;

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
                'title'         => $video->getTitle()
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-12">
                <?= $this->insert(
                    'site::meta',
                    [
                        'created'   => $video->getCreated(),
                        'updated'   => $video->getUpdated(),
                        'share'     => $page->url() . '/' . $video->getUrl()
                    ]
                ) ?>
                <div class="page-video">
                    <?php $item = $video->getVideo(); ?>
                    <?php if ($item) : ?>
                        <video class="video-js" controls preload="auto" poster=""
                            title="<?= $this->e($video->getAlt() ?? '') ?>"
                            data-setup='{
                                "techOrder": ["youtube"],
                                "sources": [
                                    <?php if ($item instanceof File) : ?>
                                        { "type": "video/mp4", "src": "<?= $this->e($url($upload($item->id()))) ?>"}
                                    <?php else : ?>
                                        { "type": "video/youtube", "src": "<?= $this->e($item) ?>"}
                                    <?php endif ?>
                                ],
                                "youtube": { "customVars": { "wmode": "transparent" } }
                            }'>
                            <p class="vjs-no-js">
                                To view this video please enable JavaScript, and consider upgrading 
                                to a web browser that 
                                <a href="https://videojs.com/html5-video-support/" target="_blank">
                                    supports HTML5 video
                                </a>
                            </p>
                        </video>
                        <script nonce="<?= $this->e($cspNonce) ?>"
                            src="<?= $this->e($asset('assets/scripts/video.min.js')) ?>"></script>
                        <script nonce="<?= $this->e($cspNonce) ?>"
                            src="<?= $this->e($asset('assets/scripts/youtube.js')) ?>"></script>
                    <?php endif ?>
                </div>
                <div class="page-content">
                    <?= $video->content ?>
                </div>
                <hr>
                <?= $this->insert('site::files', [ 'files' => $video->getFiles() ]) ?>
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
            'title'     => htmlspecialchars_decode(strip_tags($video->getTitle())),
            'data'      => htmlspecialchars_decode(strip_tags($video->content)),
            'module'    => 'videos',
            'id'        => $video->video,
            'fordate'   => $video->fordate
        ]); ?>
    </script>
<?php endif; ?>
