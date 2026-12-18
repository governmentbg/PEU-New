<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var callable $formatByteSize
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Pagination $pagination
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\DocumentsEntity> $documents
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
        'homepage'  => $page->site()->getHomepage(),
        'page'      => $page
    ]
) ?>
<?php $hasSidebar = isset($widgets['sidebar']) && count($widgets['sidebar']); ?>

<main>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <?= $this->insert('site::breadcrumb', [ 'breadcrumb' => $page->breadcrumb(), 'title' => $page->title() ]) ?>

        <?php if ($hasSidebar) : ?>
            <div class="row g-3">
                <div class="col-8">
        <?php endif; ?>

        <?= $this->insert('site::filters', [ 'action' => $page->url(), 'params' => $pagination->getParams() ]) ?>

        <?php if (count($documents)) : ?>
            <div class="row g-3">
                <?php foreach ($documents as $item) : ?>
                    <?php $files = $item->getFiles(); ?>
                    <?php if (count($files)) : ?>
                        <div class="col-lg-6 pb-lg-3">
                            <?php if (count($files) === 1) : ?>
                                <?php $file = $files[0]; ?>
                                <a class="document" href="<?= $this->e($url($upload($file->id()))) ?>">
                                    <?= $this->e($item->getTitle()) ?>
                                    <span>
                                        <?= $this->e(strtoupper($file->ext())) ?>,
                                        <?= $this->e(strtoupper($formatByteSize($file->size()))) ?>,
                                        <?= $this->e($intl('record.files.date')) ?>
                                        <?= $this->e(date('d.m.Y', strtotime($item->getDate()) ?: 0)) ?>
                                    </span>
                                </a>
                            <?php else : ?>
                                <p class="document">
                                    <?= $this->e($item->getTitle()) ?>
                                    <?php foreach ($files as $file) : ?>
                                        <a href="<?= $this->e($url($upload($file->id()))) ?>">
                                            <span><?= $this->e($file->setting('name') ?? $file->name()) ?></span>
                                        </a>
                                    <?php endforeach ?>
                                </p>
                            <?php endif ?>
                        </div>
                    <?php endif ?>
                <?php endforeach ?>
            </div>
            <?= $this->insert('site::pagination', [ 'pagination' => $pagination ]) ?>
        <?php else : ?>
            <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
        <?php endif ?>

        <?php if ($hasSidebar) : ?>
                </div>
                <aside class="col-lg-4">
                    <div class="sidebar">
                        <div class="sidebar-element">
                            <?php foreach ($widgets['sidebar'] ?? [] as $widget) : ?>
                                <?= $widget->render() ?>
                            <?php endforeach ?>
                        </div>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
</main>

<?= $this->insert(
    'site::footer',
    [
        'bottomMenu' => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenuTop' => $page->site()->getMenuByName($page->language()->lang(), 'footer_menu_top'),
        'footerMenu' => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'       => $page
    ]
) ?>

<?php if ($cli) : ?>
    <script type="index/json">
        <?= json_encode([
            'title'     => htmlspecialchars_decode(strip_tags($page->title())),
            'module'    => 'documents',
            'id'        => $page->id(),
            'page'      => $page->url()
        ]); ?>
    </script>
<?php endif; ?>