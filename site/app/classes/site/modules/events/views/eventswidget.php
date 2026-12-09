<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Uri $url
 * @var ?\vakata\collection\Collection<int,\schema\EventsEntity> $events
 * @var ?string $title
 * @var string $link
 * @var ?string $button
 * @var \vakata\intl\Intl $intl
 * @var array<int,string> $dates
 */
?>

<div class="container">
    <section class="py-3">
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
            <div class="col-lg-4">
                <div class="event-calendar">
                    <div data-calendar-theme="light"
                        class="events-calendar vanilla-calendar vanilla-calendar_default"
                        data-dates='<?= $this->e(json_encode($dates)) ?>'
                        data-location="<?= $this->e($url($link)) ?>">
                    </div>
                </div>
            </div>
            <?php foreach ($events as $event) : ?>
                <div class="col-lg-4">
                    <a href="<?= $this->e($url(rtrim($link, '/') . '/' . $event->getUrl())) ?>" class="event-card">
                        <p class="event-card__date">
                            <?php if ($start = $event->getStartDate()) : ?>
                                <span><?= $this->e(date('d.m.Y', $start)) ?></span>
                            <?php endif ?>
                            <?php if ($end = $event->getEndDate()) : ?>
                                - <span><?= $this->e(date('d.m.Y', $end)) ?></span>
                            <?php endif ?>
                        </p>
                        <h3 class="event-card__title"><?= $this->e($event->getTitle()) ?></h3>
                        <div class="event-card__meta">
                            <?php foreach ($event->getHours() as $hour) : ?>
                                <p class="event-card__time"><?= $this->e($hour) ?></p>
                            <?php endforeach ?>
                            <?php if ($event->getPlace()) : ?>
                                <p class="event-card__place"><?= $this->e($event->getPlace()) ?></p>
                            <?php endif ?>
                        </div>
                        <p class="event-card__description"><?= $this->e($event->getDescription()) ?></p>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </section>
    <hr>
</div>