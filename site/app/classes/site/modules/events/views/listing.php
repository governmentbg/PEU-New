<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var \webpublic\components\Pagination $pagination
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\EventsEntity> $events
 * @var bool $hasImage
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
        <?= $this->insert('site::breadcrumb', [ 'breadcrumb' => $page->breadcrumb(), 'title' => $page->title() ]) ?>
        <?= $this->insert('site::filters', [ 'action' => $page->url(), 'params' => $pagination->getParams() ]) ?>

        <?php if (count($events)) : ?>
            <div class="row g-3">
                <?php foreach ($events as $event) : ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="<?= $this->e($url($page->url() . '/' . $event->getUrl())) ?>" class="event-card">
                            <p class="event-card__date">
                                <?php if ($start = $event->getStartDate()) : ?>
                                    <span><?= $this->e(date('d.m.Y', $start)) ?></span>
                                <?php endif ?>
                                <?php if ($end = $event->getEndDate()) : ?>
                                    - <span><?= $this->e(date('d.m.Y', $end)) ?></span>
                                <?php endif ?>
                            </p>
                            <h3 class="event-card__title"><?= $this->e($event->getTitle()) ?></h3>
                            <div class="event-card__meta">
                                <?php foreach ($event->getHours() as $hour) : ?>
                                    <p class="event-card__time"><?= $this->e($hour) ?></p>
                                <?php endforeach ?>
                                <?php if ($event->getPlace()) : ?>
                                    <p class="event-card__place"><?= $this->e($event->getPlace()) ?></p>
                                <?php endif ?>
                            </div>
                            <p class="event-card__description"><?= $this->e($event->getDescription()) ?></p>
                        </a>
                    </div>
                <?php endforeach ?>
            </div>
            <?= $this->insert('site::pagination', [ 'pagination' => $pagination ]) ?>
        <?php else : ?>
            <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
        <?php endif ?>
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