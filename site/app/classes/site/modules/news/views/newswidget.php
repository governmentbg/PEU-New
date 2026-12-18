<?php

/**
 * @var \vakata\views\View $this
 * @var callable $upload
 * @var \vakata\http\Uri $url
 * @var ?\vakata\collection\Collection<int,\schema\NewsEntity> $news
 * @var int $type
 * @var ?string $title
 * @var string $link
 * @var ?string $button
 * @var \vakata\intl\Intl $intl
 */
?>
<div class="container">
    <section class="py-5">
        <div class="row align-content-center">
            <?php if (isset($title)) : ?>
                <div class="col-6">
                    <h2 class="section-title"><?= $this->e($title) ?></h2>
                </div>
            <?php endif ?>
            <div class="col-auto ms-auto">
                <?php if (isset($button)) : ?>
                    <a class="u-btn u-btn--dark u-btn--s u-btn--right" href="<?= $this->e($url($link)) ?>">
                        <?= $this->e($button) ?>
                    </a>
                <?php endif ?>
            </div>
        </div>
        <div class="row my-3 g-3 g-md-4">
            <?php foreach ($news ?? [] as $item) : ?>
                <?php if ($type === 1) : ?>
                    <div class="col-md-6">
                        <a class="news-card" href="<?= $this->e($url(rtrim($link, '/') . '/' . $item->getUrl())) ?>">
                            <div class="row g-2">
                                <div class="col-lg-4">
                                    <div class="news-card__thumb">
                                    <?php if ($image = $item->getImage()) : ?>
                                        <div class="news-card__thumb--blur">
                                            <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 210 ]))) ?>"
                                                alt="<?= $this->e($image->setting('title') ?? '') ?>">
                                        </div>
                                        <img src="<?= $this->e($url($upload($image->id(), [ 'w' => 210 ]))) ?>"
                                        alt="<?= $this->e($image->setting('title') ?? '') ?>">
                                    <?php endif ?>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="news-card__data">
                                        <h3 class="news-card__title"><?= $this->e($item->getTitle()) ?></h3>
                                        <?php if ($date = $item->getDate()) : ?>
                                            <p class="news-card__meta">
                                                <span><?= $this->e($intl->date('short', $date)) ?></span>
                                            </p>
                                        <?php endif ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php elseif ($type === 2) : ?>
                    <div class="col-lg-4">
                        <a class="event-card" href="<?= $this->e($url(rtrim($link, '/') . '/' . $item->getUrl())) ?>">
                            <p class="event-card__date">
                                <span><?= $this->e(date('d.m.Y', $item->getDate())) ?></span>
                            </p>
                            <h3 class="event-card__title"><?= $this->e($item->getTitle()) ?></h3>
                        </a>
                    </div>
                <?php elseif ($type === 3) : ?>
                    <div class="col-md-6 col-lg-3">
                        <a class="project-card" href="<?= $this->e($url(rtrim($link, '/') . '/' . $item->getUrl())) ?>">
                            <h3 class="project-card__title"><?= $this->e($item->getTitle()) ?></h3>
                        </a>
                    </div>
                <?php endif ?>
            <?php endforeach ?>
        </div>
    </section>
    <?php if ($type !== 3) : ?>
        <hr>
    <?php endif ?>
</div>