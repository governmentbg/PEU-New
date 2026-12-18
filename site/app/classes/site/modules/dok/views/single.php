<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\DocalendarEntity $calendar
 * @var bool $cli
 * @var string $cspNonce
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
        <?= $this->insert(
            'site::breadcrumb',
            [
                'breadcrumb'    => $page->breadcrumb(),
                'title'         => $calendar->getLongName()
            ]
        ) ?>

        <div class="row">
            <div class="col-lg-12">
                <div class="page-meta">
                    <div class="row">
                        <?php if (isset($calendar->event_date)) : ?>
                            <div class="col-6 col-md-auto">
                                <p><?= $this->e($intl('record.created')) ?>
                                    <span><?= $this->e(date('d.m.Y', $calendar->getEventDate())) ?></span>
                                </p>
                            </div>
                        <?php endif ?>
                        <?php if (isset($calendar->next_workday)) : ?>
                            <div class="col-6 col-md-auto">
                                <p><?= $this->e($intl('record.next_work_day')) ?>
                                    <span><?= $this->e(date('d.m.Y', $calendar->getNextWorkDay())) ?></span>
                                </p>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
                <div class="page-content">
                    <?= $calendar->description ?>
                    <p><?=  $this->e($calendar->docregulations->name) ?></p>
                </div>
                <?php if (count($calendar->categories_keywords->toArray())) : ?>
                    <?= $this->insert('site::keywords', [
                    'page' => $page,
                    'keywords' => $calendar->categories_keywords->toArray()
                ]) ?>
                <?php endif; ?>
            </div>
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
<?php if ($cli) : ?>
    <script type="index/json">
        <?= json_encode([
            'title'     => htmlspecialchars_decode(strip_tags($calendar->getName())),
            'module'    => 'docalendar',
            'id'        => $calendar->calendar
        ]); ?>
    </script>
<?php endif; ?>