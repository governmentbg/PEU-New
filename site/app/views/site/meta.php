<?php
/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var ?int $created
 * @var ?int $updated
 * @var ?string $share
 * @var \vakata\http\Uri $url
 */
?>
<div class="page-meta">
    <div class="row">
        <?php if (isset($created) && $created) : ?>
            <div class="col-6 col-md-auto">
                <p><?= $this->e($intl('record.created')) ?>
                    <span><?= $this->e(date('d.m.Y', $created)) ?></span>
                </p>
            </div>
        <?php endif ?>
        <?php if (isset($updated) && $updated) : ?>
            <div class="col-6 col-md-auto">
                <p><?= $this->e($intl('record.updated')) ?>
                    <span><?= $this->e(date('d.m.Y', $updated)) ?></span>
                </p>
            </div>
        <?php endif ?>
        <?php if (isset($share) && $share) : ?>
            <div class="col-6 col-md-auto ms-md-auto">
                <div class="share-widget" aria-label="social netwoorsk">
                    <h2 class="widget-title text-md-end"><?= $this->e($intl('record.share')); ?></h2>
                    <ul class="social-list">
                        <li>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $this->e($url->getScheme()
                                . ':' . $url($share, [], true)); ?>"
                                class="social-link social-link--facebook">
                                <span class="visually-hidden">facebook</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= $this->e($url->getScheme()
                                . ':' . $url($share, [], true)); ?>"
                                class="social-link social-link--lin">
                                <span class="visually-hidden">linkedin</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://x.com/intent/tweet?url=<?= $this->e($url->getScheme() . ':'
                                . $url($share, [], true)); ?>"
                                class="social-link social-link--x">
                                <span class="visually-hidden">x</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        <?php endif ?>
    </div>
</div>