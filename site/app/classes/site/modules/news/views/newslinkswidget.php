<?php

/**
 * @var \vakata\views\View $this
 * @var callable $upload
 * @var \vakata\http\Uri $url
 * @var ?\vakata\collection\Collection<int,\schema\NewsEntity> $news
 * @var ?string $title
 * @var string $link
 * @var array<int,array{icon:string,title:string,link:string}> $links
 * @var \vakata\intl\Intl $intl
 */
?>

<?php if (!is_null($news) && !is_null($links) && count($news) && count($links)) : ?>
    <div class="container">
        <section class="py-3">
            <?php if (isset($title)) : ?>
                 <div class="row align-content-center mb-3">
                    <div class="col-6">
                        <h2 class="section-title my-3"><?= $this->e($title) ?></h2> 
                    </div>
                    <div class="col-auto ms-auto">
                        <a class="u-btn u-btn--dark u-btn--s u-btn--right" href="<?= $this->e($url($link)) ?>">
                            <?= $this->e($intl('Всички новини')) ?>
                        </a>
                    </div>
                </div>
            <?php endif ?>
            <div class="row g-3 g-md-4">
                <div class="col-xl-8">
                    <div class="row g-md-0 news-card--hover__container">
                        <?php foreach ($news as $key => $item) : ?>
                            <a class="news-card news-card--hover <?= $this->e($key === 0 ? 'active' : '') ?>"
                                href="<?= $this->e($url($link . '/' . $item->getUrl())) ?>"
                                <?php if ($image = $item->getImage()) : ?>
                                    title="<?= $this->e($image->setting('title') ?? '') ?>">
                                <?php endif ?>
                                <div class="row g-2 g-lg-0">
                                    <div class="col-md-6">
                                        <?php if (isset($image) && $image) : ?>
                                            <div class="news-card__thumb">
                                                <div class="news-card__thumb--blur">
                                                    <img src="<?= $this->e($url(
                                                        $upload(
                                                            $image->id(),
                                                            [ 'w' => 600 ]
                                                        )
                                                    )) ?>"
                                                        alt="<?= $this->e($image->setting('title') ?? '') ?>">
                                                </div>
                                                <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 600 ]))) ?>"
                                                    alt="<?= $this->e($image->setting('title') ?? '') ?>">
                                            </div>
                                        <?php endif ?>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="news-card__data">
                                            <h3 class="news-card__title">
                                                <?= $this->e($item->getTitle()) ?>
                                            </h3>
                                            <p class="news-card__meta">
                                                <span><?= $this->e($intl->date('short', $item->getDate())) ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach ?>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="row g-3">
                        <?php foreach ($links as $link) : ?>
                            <div class="col-12">
                                <a href="<?= $this->e($url($link['link'])) ?>" class="service-card">
                                    <div class="serrvice-card__icon">
                                        <span class="material-symbols-outlined" aria-disabled="true">
                                            <?= $this->e($link['icon']) ?>
                                        </span>
                                    </div>
                                    <div class="service-card__name"><?= $this->e($link['title']) ?></div>
                                </a>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </section>
        <hr>
    </div>
<?php endif ?>