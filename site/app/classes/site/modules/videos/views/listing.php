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
 * @var \vakata\collection\Collection<int,\schema\VideosEntity> $videos
 */

use vakata\files\File;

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

        <?php if (count($videos)) : ?>
            <div class="row g-3">
                <?php foreach ($videos as $item) : ?>
                    <div class="col-md-6 col-lg-4">
                        <a class="news-card" href="<?= $this->e($url($page->url() . '/' . $item->getUrl())) ?>">
                            <div class="news-card__thumb">
                                <?php $image = $item->getImage(); ?>
                                <?php if ($image instanceof File) : ?>
                                    <div class="news-card__thumb--blur">
                                        <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 420 ]))) ?>"
                                            alt="<?= $this->e($item->getPosterAlt() ?? '') ?>">
                                    </div>
                                    <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 420 ]))) ?>"
                                        alt="<?= $this->e($item->getPosterAlt() ?? '') ?>">
                                <?php elseif (is_string($image)) : ?>
                                    <div class="news-card__thumb--blur">
                                        <img src="<?= $this->e($image) ?>"
                                            alt="<?= $this->e($item->getPosterAlt() ?? '') ?>">
                                    </div>
                                    <img src="<?= $this->e($image) ?>"
                                        alt="<?= $this->e($item->getPosterAlt() ?? '') ?>">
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
        'bottomMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenuTop' => $page->site()->getMenuByName($page->language()->lang(), 'footer_menu_top'),
        'footerMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'          => $page
    ]
) ?>