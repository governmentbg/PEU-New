<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Uri $url
 * @var array<int,array{url:string,description:?string,title:?string}> $videos
 * @var callable $upload
 * @var callable $asset
 * @var string $cspNonce
 */
?>
<?php if (count($videos)) : ?>
    <?php foreach ($videos as $item) : ?>
        <div class="page-video">
            <?php if (isset($item['title'])) : ?>
                <h2><?= $this->e($item['title']) ?></h2>
            <?php endif ?>
            <video  class="video-js" controls preload="auto" poster=""
            data-setup='{
                "techOrder": ["youtube"],
                "sources": [{ "type": "video/youtube", "src": "<?= $this->e($item['url']) ?>"}],
                "youtube": { "customVars": { "wmode": "transparent" } }
            }'>
                <p class="vjs-no-js">
                    To view this video please enable JavaScript, and consider upgrading to a web browser that
                    <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>
                </p>
            </video>
            <?php if (isset($item['description'])) : ?>
                <p><?= $this->e($item['description']) ?></p>
            <?php endif ?>
        </div>
    <?php endforeach ?>
    <script nonce="<?= $this->e($cspNonce) ?>" src="<?= $this->e($asset('assets/scripts/video.min.js')) ?>"></script>
    <script nonce="<?= $this->e($cspNonce) ?>" src="<?= $this->e($asset('assets/scripts/youtube.js')) ?>"></script>
<?php endif ?>