<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var callable $formatByteSize
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\DocumentsEntity $documents
 */
?>
<?php
$this->layout(
    'site::html',
    [ 'title' => $documents->getTitle(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss') ]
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
<main>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <?= $this->insert('site::breadcrumb', [ 'breadcrumb' => [], 'title' => $documents->getTitle() ]) ?>

        <div class="row g-3">
            <?php $files = $documents->getFiles(); ?>
            <?php if (count($files)) : ?>
                <div class="col-lg-12 pb-lg-3">
                    <?php if (count($files) === 1) : ?>
                        <?php $file = $files[0]; ?>
                        <a class="document" href="<?= $this->e($url($upload($file->id()))) ?>">
                            <?= $this->e($documents->getTitle()) ?>
                            <span>
                                <?= $this->e(strtoupper($file->ext())) ?>,
                                <?= $this->e(strtoupper($formatByteSize($file->size()))) ?>,
                                <?= $this->e($intl('record.files.date')) ?>
                                <?= $this->e(date('d.m.Y', strtotime($documents->getDate()) ?: 0)) ?>
                            </span>
                        </a>
                    <?php else : ?>
                        <p class="document">
                            <?= $this->e($documents->getTitle()) ?>
                            <?php foreach ($files as $file) : ?>
                                <a href="<?= $this->e($url($upload($file->id()))) ?>">
                                    <span><?= $this->e($file->setting('name') ?? $file->name()) ?></span>
                                </a>
                            <?php endforeach ?>
                        </p>
                    <?php endif ?>
                </div>
            <?php endif ?>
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
        'footerMenuTop' => $page->site()->getMenuByName($page->language()->lang(), 'footer_menu_top'),
        'footerMenu' => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'       => $page
    ]
) ?>
