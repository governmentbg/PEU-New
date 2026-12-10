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
 * @var \vakata\collection\Collection<int,\schema\MessagesEntity> $messages
 * @var ?bool $success
 * @var ?array $errors
 * @var string $captcha
 * @var string $hash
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
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <?= $this->insert('site::breadcrumb', [ 'breadcrumb' => $page->breadcrumb(), 'title' => $page->title() ]) ?>
        <?= $this->insert('site::filters', [ 'action' => $page->url(), 'params' => $pagination->getParams() ]) ?>

        <?php if (count($messages)) : ?>
            <div class="row g-3">
                <?php foreach ($messages as $item) : ?>
                    <div class="col-12">
                        <a class="news-card" href="<?= $this->e($url($page->url() . '/' . $item->getUrl())) ?>">
                            <div class="news-card__data">
                                <h3 class="news-card__title"><?= $this->e($item->getTitle()) ?></h3>
                                <p class="news-card__meta">
                                    <span><?= $this->e($intl->date('short', $item->getDate())) ?></span>
                                </p>
                            </div>
                        </a>
                    </div>
                <?php endforeach ?>
            </div>
            <?= $this->insert('site::pagination', [ 'pagination' => $pagination ]) ?>
        <?php else : ?>
            <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
        <?php endif ?>
        <?= $this->insert(
            'site::subscribe',
            [
                'success'   => $success,
                'errors'    => $errors,
                'captcha'   => $captcha,
                'hash'      => $hash,
                'cspNonce'  => $cspNonce,
                'page'      => $page
            ]
        ) ?>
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