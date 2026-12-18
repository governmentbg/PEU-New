<?php

/**
 * @var \vakata\views\View $this
 * @var callable $upload
 * @var callable $asset
 * @var \vakata\http\Uri $url
 * @var ?string $title
 * @var ?\vakata\files\File $image
 * @var ?\vakata\files\File $file
 * @var ?string $videoUrl
 * @var ?string $description
 * @var \vakata\intl\Intl $intl
 * @var string $cspNonce
 */
?>
<div class="page-video">
    <?php if (isset($title)) : ?>
        <h2 class="section-title"><?= $this->e($title) ?></h2>
    <?php endif ?>
    <?php if (isset($file) || isset($videoUrl)) : ?>
        <video class="video-js" controls preload="auto" poster=""
            title="<?= $this->e($description ?? '') ?>"
            data-setup='{
                "techOrder": ["youtube"],
                "sources": [
                    <?php if (isset($file)) : ?>
                        { "type": "video/mp4", "src": "<?= $this->e($url($upload($file->id()))) ?>"}
                    <?php else : ?>
                        { "type": "video/youtube", "src": "<?= $this->e($videoUrl) ?>"}
                    <?php endif ?>
                ],
                "youtube": { "customVars": { "wmode": "transparent" } }
            }'>
            <p class="vjs-no-js">
                To view this video please enable JavaScript, and consider upgrading to a web browser that
                <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>
            </p>
        </video>
    <?php endif ?>
</div>
<?php if (isset($description)) : ?>
    <p><?= $this->e($description) ?></p>
<?php endif ?>
