<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<string,array<int,\schema\ServicesEntity>> $services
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

        <?php if (count($services)) : ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="accordion" id="accordionWidget">
                        <?php $index = 0; ?>
                        <?php foreach ($services as $section => $items) : ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse-<?= $this->e((string) $index); ?>" 
                                        aria-expanded="false"
                                        aria-controls="collapse-<?= $this->e((string) $index); ?>">
                                       <?= $this->e($section) ?>
                                    </button>
                                </h2>
                                <div id="collapse-<?= $this->e((string) $index++); ?>" 
                                    class="accordion-collapse collapse"
                                    data-bs-parent="#accordionWidget">
                                    <div class="accordion-body">
                                        <ul class="services-list">
                                            <?php foreach ($items as $item) : ?>
                                                <li>
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <?php if ($item->iisda) : ?>
                                                                <h3 class="services-list__title">
                                                                    <?= $this->e((string) $item->iisda) ?>
                                                                </h3>
                                                            <?php endif ?>
                                                        </div>
                                                        <div class="col-md-10">
                                                            <a
                                                                <?php if ($item->url) : ?>
                                                                    href="<?= $this->e($item->url) ?>"
                                                                    target="_blank" rel="norefferrer"
                                                                <?php else : ?>
                                                                    href="#"
                                                                <?php endif ?>
                                                            >
                                                                <?= $this->e($item->name) ?>
                                                            </a>
                                                            <?php if ($item->description) : ?>
                                                                <p><?= $this->e($item->description) ?></p>
                                                            <?php endif ?>
                                                        </div>
                                                    </div>
                                                </li>
                                            <?php endforeach ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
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
        'bottomMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenuTop' => $page->site()->getMenuByName($page->language()->lang(), 'footer_menu_top'),
        'footerMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'          => $page
    ]
) ?>