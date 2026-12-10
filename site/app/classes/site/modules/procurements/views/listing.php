<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var \webpublic\components\Pagination $pagination
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\ProcurementsEntity> $procurements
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
        <?php if (count($procurements)) : ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="e-services">
                        <div class="row d-none d-lg-flex">
                            <div class="col-md-6 col-lg-3">
                                <h3 class="table-th"><?= $this->e($intl('procurements.date')) ?></h3>
                            </div>
                            <div class="col-md-6 col-lg-5">
                                <h3 class="table-th"><?= $this->e($intl('procurements.title')) ?></h3>
                            </div>
                            <div class="col-6 col-lg-2">
                                <h3 class="table-th"><?= $this->e($intl('procurements.type')) ?></h3>
                            </div>
                            <div class="col-6 col-lg-2">
                                <h3 class="table-th"><?= $this->e($intl('procurements.status')) ?></h3>
                            </div>
                        </div>
                        <ul class="e-services__list">
                            <?php foreach ($procurements as $item) : ?>
                                <li>
                                    <div class="e-service">
                                        <div class="row g-3">
                                            <div class="col-6 mobile-vissible">
                                                <h3 class="table-th"><?= $this->e($intl('procurements.date')) ?></h3>
                                            </div>
                                            <div class="col-6 col-lg-3">
                                                <time datetime="<?= $this->e(date('Y-m-d', $item->getDate())) ?>">
                                                    <?= $this->e($intl->date('short', $item->getDate())) ?>
                                                </time>
                                            </div>
                                            <div class="col-6 mobile-vissible">
                                                <h3 class="table-th"><?= $this->e($intl('procurements.title')) ?></h3>
                                            </div>
                                            <div class="col-6 col-lg-5">
                                                <a href="<?= $this->e($url($page->url() . '/' . $item->getUrl())) ?>"
                                                    class="e-service__link">
                                                    <?= $this->e($item->getDescription()); ?>
                                                </a>
                                            </div>
                                            <div class="col-6 mobile-vissible">
                                                <h3 class="table-th"><?= $this->e($intl('procurements.type')) ?></h3>
                                            </div>
                                            <div class="col-6 col-lg-2"><?= $this->e($item->getType()) ?></div>
                                            <div class="col-6 mobile-vissible">
                                                <h3 class="table-th"><?= $this->e($intl('procurements.status')) ?></h3>
                                            </div>
                                            <div class="col-6 col-lg-2"><?= $this->e($item->getStatus()) ?></div>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                </div>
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