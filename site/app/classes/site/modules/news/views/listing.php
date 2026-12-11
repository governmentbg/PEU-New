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
 * @var \vakata\collection\Collection<int,\schema\NewsEntity> $news
 * @var \vakata\collection\Collection<int,\schema\NewsEntity> $top
 * @var bool $hasImage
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
        <?php if (count($top)) : ?>
            <div class="row g-3">
                <?php foreach ($top as $item) : ?>
                    <div class="col-md-6 col-lg-4">
                        <a class="news-card" href="<?= $this->e($url($page->url() . '/' . $item->getUrl())) ?>">
                            <?php if ($hasImage) : ?>
                                <div class="news-card__thumb">
                                    <?php if ($image = $item->getImage()) : ?>
                                        <div class="news-card__thumb--blur">
                                            <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 420 ]))) ?>"
                                                alt="<?= $this->e($item->getTitle()) ?>">
                                        </div>
                                        <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 420 ]))) ?>"
                                            alt="<?= $this->e($item->getTitle()) ?>">
                                    <?php endif ?>
                                </div>
                            <?php endif ?>
                            <div class="news-card__data">
                                <h3 class="news-card__title"><?= $this->e($item->getTitle()) ?></h3>
                                <p class="news-card__meta">
                                    <span><?= $this->e($intl->date('short', $item->getDate())) ?></span>
                                </p>
                            </div>
                        </a>
                    </div>
                <?php endforeach ?>
                <hr class="mt-5">
            </div>
        <?php endif ?>
        <?= $this->insert('site::filters', [ 'action' => $page->url(), 'params' => $pagination->getParams() ]) ?>
        <?php if (count($news)) : ?>
            <div class="row g-3">
                <?php if ($hasImage) : ?>
                    <?php foreach ($news as $item) : ?>
                        <div class="col-md-6 col-lg-4">
                            <a class="news-card" href="<?= $this->e($url($page->url() . '/' . $item->getUrl())) ?>">
                                <div class="news-card__thumb">
                                    <?php if ($image = $item->getImage()) : ?>
                                        <div class="news-card__thumb--blur">
                                            <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 420 ]))) ?>"
                                                alt="<?= $this->e($image->setting('title') ?? '') ?>">
                                        </div>
                                        <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 420 ]))) ?>"
                                            alt="<?= $this->e($image->setting('title') ?? '') ?>">
                                    <?php endif ?>
                                </div>
                                <div class="news-card__data">
                                    <h3 class="news-card__title">
                                        <?= $this->e($item->getTitle()) ?>
                                    </h3>
                                    <p class="news-card__meta">
                                        <span><?= $this->e($intl->date('short', $item->getDate())) ?></span>
                                    </p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach ?>
                <?php else : ?>
                    <?php foreach ($news as $item) : ?>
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
                <?php endif ?>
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