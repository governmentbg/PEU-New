<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\NraservicesEntity> $services
 * @var string $subtitle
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
        <?= $this->insert('site::breadcrumb', [
                'breadcrumb' => $page->breadcrumb(),
                'title' => $page->title(),
                'subtitle' => $subtitle
            ])
?>

        <div class="row">
            <div class="col-lg-12">
                <?php if (count($services)) : ?>
                    <?php foreach ($services as $item) : ?>
                    <section <?= count($item->getServiceRest()) ? 'class="toggle-content"' : '' ?>>
                        <h2 class="section-title"><?= $this->e($item->getTitle()) ?></h2>
                        <div class="row mt-3 g-3 g-lg-4">
                            <?php foreach ($item->getServiceFirstFour() as $v) : ?>
                            <div class="col-md-6 col-lg-3">
                                <a href="<?= $this->e($v['link']) ?>"><?= $this->e($v['name']) ?></a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($item->getServiceRest())) : ?>
                        <div>
                            <div class="toggle-content__container">
                                <div class="row mt-3 g-3 g-lg-4">
                                    <?php foreach ($item->getServiceRest() as $v) : ?>
                                    <div class="col-md-6 col-lg-3">
                                        <a href="<?= $this->e($v['link']) ?>">
                                            <?= $this->e($v['name']) ?>
                                        </a>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <button class="toggle-content__btn" aria-expanded="false">
                                <span><?= $this->e($intl('nraservice.all')) ?></span> 
                                <span class="visually-hidden">
                                    <?= $this->e($intl('nraservice.from')) ?>
                                </span>
                            </button>
                        </div>
                        <?php endif; ?>
                        <hr>
                    </section>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
                <?php endif; ?>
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