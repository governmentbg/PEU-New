<?php
/**
 * @var \vakata\views\View $this
 * @var ?string $type
 * @var ?string $path
 * @var ?string $title
 * @var ?string $clss
 * @var ?string $image
 * @var ?array<string,string> $meta
 * @var \vakata\http\Uri $url
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var callable $upload
 * @var ?bool $errorPage
 */
?>
<!DOCTYPE html>
<html lang="<?= $this->e($intl('_locale.code.short')) ?>">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            <?= $this->e((($title ?? 'Title') . ' - ') . (isset($meta['prefix']) ? $meta['prefix'] : '')) ?>
        </title>
        <meta property="og:locale" content="<?= $this->e($intl('_locale.code.long')) ?>" />
        <meta property="og:type"   content="<?= $this->e($meta['og:type'] ?? $type ?? 'website') ?>" />
        <meta property="og:title"  content="<?= $this->e($meta['og:title'] ?? $title ?? 'Title') ?>" />
        <meta property="og:url"    content="<?= $this->e($url->getScheme() . ':'
            . $url($meta['og:url'] ?? $path ?? $url->self(true), [], true)) ?>" />
        <meta property="og:image"
            content="<?= $this->e(isset($meta['og:image'])
                ? ($url->getScheme() . ':' . $url($upload((int) $meta['og:image']), [], true))
                : $url->getScheme() . ':' . $asset('assets/ogimage.png', [], true)) ?>" />
        <meta property="twitter:image"
            content="<?= $this->e(isset($meta['twitter:image'])
                ? ($url->getScheme() . ':' . $url($upload((int) $meta['twitter:image']), [], true))
                : $url->getScheme() . ':' . $asset('assets/ogimage.png', [], true)) ?>" />
        <meta property="twitter:url" content="<?= $this->e($url->getScheme() . ':' .
            $url($meta['twitter:url'] ?? $path ?? $url->self(true), [], true)) ?>" />
        <meta property="twitter:domain" content="<?= $this->e($url->getHost()) ?>" />
        <?php if (isset($meta)) : ?>
            <?php foreach ($meta as $tag => $value) : ?>
                <?php if (
                !in_array($tag, [
                    'og:locale',
                    'og:type',
                    'og:title',
                    'og:url',
                    'og:image',
                    'twitter:domain',
                    'twitter:url' ]) && $tag
) : ?>
                    <meta property="<?= $this->e($tag) ?>" content="<?= $this->e($value) ?>" />
                <?php endif ?>
            <?php endforeach ?>
        <?php endif ?>

        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/bootstrap.min.css')) ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/framebox/framebox.css')) ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/video-js.css')) ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/calendar/vanilla-calendar.layout.min.css')) ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/carousel-mini/carousel-mini.css')) ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/main.css')) ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/flatpickr.css')) ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/accessibility/accessibility.css')) ?>" />
        <link rel="stylesheet" href="<?= $this->e($asset('assets/css/secondary.css')) ?>" />

        <?= $this->section('head'); ?>
    </head>
    <body class="<?= $this->e($clss ?? '') ?>">
        <?= $this->section('content'); ?>
        <?php if (!isset($errorPage) || !$errorPage) : ?>
            <button id="scrollToTop" class="scroll-to-top d-block" 
                aria-label="<?= $this->e($intl('превъртете до горе')) ?>" 
                title="<?= $this->e($intl('нагоре')) ?>"></button>
        <?php endif ?>
        <script src="<?= $this->e($asset('assets/calendar/vanilla-calendar.min.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/events.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/bootstrap.bundle.min.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/accessibility/accessibility.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/moment.min.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/flatpickr.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/flatpickr-bg.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/index.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/banner-carousel.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/carousel-mini/carousel-mini.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/page-gallery.js')) ?>"></script>
        <script src="<?= $this->e($asset('assets/scripts/nra-multiselect.js')) ?>"></script>
        <script src="<?=$this->e($asset('assets/scripts/video.min.js'))?>"></script>
        <script src="<?=$this->e($asset('assets/scripts/youtube.js'))?>"></script>
        <?= $this->section('scripts'); ?>
    </body>
</html>
