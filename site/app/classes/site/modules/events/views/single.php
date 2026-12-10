<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\EventsEntity $event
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
                'title'         => $event->getTitle(),
                'subtitle'      => $event->getDescription()
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-8">
                <?= $this->insert(
                    'site::meta',
                    [
                        'created'   => $event->getCreated(),
                        'updated'   => $event->getUpdated(),
                        'share'     => $page->url() . '/' . $event->getUrl()
                    ]
                ) ?>
                <?= $this->insert('site::images', [ 'images' => $event->getImages() ]) ?>
                <?php if ($event->galleries) : ?>
                    <?= $this->insert('site::videos', [ 'videos' => $event->galleries->getVideos() ]) ?>
                <?php endif ?>
                <div class="page-content">
                    <?= $event->content ?>
                </div>
                <hr>
                <?= $this->insert('site::files', [ 'files' => $event->getFiles() ]) ?>
            </div>
            <aside class="col-lg-4">
                <div class="sidebar">
                    <div class="sidebar-element">
                        <?php $start = $event->getStartDate(); ?>
                        <?php $end = $event->getEndDate(); ?>
                        <?php if ($start || $end) : ?>
                            <p class="event-date">
                                <small><?= $this->e($intl('events.duration')) ?></small>
                                <?php if ($start) : ?>
                                    <time datetime="<?= $this->e(date('Y-m-d', $start)) ?>">
                                        <?= $this->e(date('d.m.Y', $start)) ?>
                                    </time>
                                <?php endif ?>
                                <?php if ($end) : ?>
                                    - <time datetime="<?= $this->e(date('Y-m-d', $end)) ?>">
                                        <?= $this->e(date('d.m.Y', $end)) ?>
                                    </time>
                                <?php endif ?>
                            </p>
                        <?php endif ?>
                        <?php if (count($hours = $event->getHours())) : ?>
                            <div class="event-card__meta">
                                <?php foreach ($hours as $hour) : ?>
                                    <p class="event-time"><?= $this->e($hour) ?></p>
                                <?php endforeach ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($event->getPlace()) : ?>
                            <small><?= $this->e($intl('events.place')) ?></small>
                            <p><?= $this->e($event->getPlace()) ?></p>
                        <?php endif ?>
                    </div>
                </div>
            </aside>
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
            'title'     => htmlspecialchars_decode(strip_tags($event->getTitle())),
            'data'      => htmlspecialchars_decode(strip_tags($event->content)),
            'module'    => 'events',
            'id'        => $event->event,
            'fordate'   => $event->date_start
        ]); ?>
    </script>
<?php endif; ?>