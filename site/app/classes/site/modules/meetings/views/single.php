<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\MeetingsEntity $meeting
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
                'title'         => $meeting->getTitle()
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-12">
                <?= $this->insert(
                    'site::meta',
                    [
                        'created'   => $meeting->getCreated(),
                        'updated'   => $meeting->getUpdated(),
                        'share'     => $page->url() . '/' . $meeting->getUrl()
                    ]
                ) ?>
                <div class="page-content">
                    <?= $meeting->content ?>
                </div>
                <?php
                $videos = [];
                if ($meeting->getLive()) {
                    $videos[] = [ 'url' => $meeting->getLive(), 'title' => $intl('meetings.live') ];
                }
                if ($meeting->getVideo()) {
                    $videos[] = [ 'url' => $meeting->getVideo(), 'title' => $intl('meetings.video') ];
                }
                ?>
                <?= $this->insert('site::videos', [ 'videos' => $videos ]) ?>
                <hr>
                <?= $this->insert('site::files', [ 'files' => $meeting->getFiles() ]) ?>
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
        'bottomMenu' => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenu' => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'       => $page
    ]
) ?>
<?php if ($cli) : ?>
    <script type="index/json">
        <?= json_encode([
            'title'     => htmlspecialchars_decode(strip_tags($meeting->getTitle())),
            'data'      => htmlspecialchars_decode(strip_tags($meeting->content)),
            'module'    => 'meetings',
            'id'        => $meeting->meeting,
            'fordate'   => $meeting->datefor
        ]); ?>
    </script>
<?php endif; ?>