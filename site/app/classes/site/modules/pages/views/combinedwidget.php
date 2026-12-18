<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Uri $url
 * @var ?array{temp:int,icon:string,created:int} $weather
 * @var ?string $signals
 * @var ?string $polls
 * @var ?\schema\PollsEntity $poll
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 */
?>
<?php if (isset($weather) || isset($signals) || isset($polls)) : ?>
    <div class="container">
        <section class="py-3">
            <div class="row my-3 g-3 g-md-4">
                <?php if (isset($weather) || isset($signals)) : ?>
                    <div class="col-md-<?= $this->e(isset($polls) && isset($poll) ? '6' : '12') ?>">
                        <div class="row g-3">
                            <?php if (isset($weather)) : ?>
                                <div class="col-12">
                                    <div class="weather-card">
                                        <h2 class="weather-card__title"><?= $this->e($intl('weather.title')) ?></h2>
                                        <div class="row align-content-center">
                                            <div class="col-3">
                                                <div class="weather-card__icon">
                                                    <img
                                                        src="<?= $this->e($asset('assets/images/svg/weather/' .
                                                        $weather['icon'] . '.svg')) ?>"
                                                        alt="<?= $this->e((string) $weather['temp']) ?>" />
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="weather-card__deg">
                                                    <?= $this->e((string) $weather['temp']) ?>°C
                                                </div>
                                            </div>
                                            <div class="col-6 d-flex flex-column align-content-end">
                                                <p class="weather-card__date">
                                                    <?= $this->e(date('d.m.Y', $weather['created'])) ?>
                                                </p>
                                                <a href="https://openweathermap.org/" class="weather-card__source"
                                                    target="_blank" rel="norefferer">openweathermap.org</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif ?>
                            <?php if (isset($signals)) : ?>
                                <div class="col-12">
                                    <div class="questionnaire bgrnd-black-50">
                                        <h2 class="questionnaire__title"><?= $this->e($intl('signals.title')) ?></h2>
                                        <div class="row g-3">
                                            <div class="col-auto">
                                                <a href="<?= $this->e($url($signals)) ?>" class="u-btn">
                                                    <?= $this->e($intl('signals.submit')) ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                <?php endif ?>
                <?php if (isset($polls) && isset($poll)) : ?>
                    <div class="col-md-<?= $this->e(isset($weather) || isset($signals) ? '6' : '12') ?>">
                        <div class="questionnaire">
                            <h2 class="questionnaire__title"><?= $this->e($poll->getTitle()) ?></h2>
                            <p><?= $this->e($poll->getDescription()) ?></p>
                            <div class="row g-3">
                                <div class="col-auto">
                                    <a href="<?= $this->e($url(rtrim($polls, '/') . '/' . $poll->getUrl())) ?>"
                                        class="u-btn">
                                        <?= $this->e($intl('polls.goto')) ?>
                                    </a>
                                </div>
                                <div class="col-auto">
                                    <a href="<?= $this->e($url($polls)) ?>" class="u-btn u-btn--dark">
                                        <?= $this->e($intl('polls.all')) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif ?>
            </div>
        </section>
        <hr>
    </div>
<?php endif ?>