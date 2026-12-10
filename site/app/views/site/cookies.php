<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 */
?>
<div id="gdprBanner" class="cookies">
    <div class="container pt-5 pb-5">
        <p>
            <?= $this->e($intl->get('cookies.text')) ?>
            <a href="/privacy-policy.html" target="_blank"><?= $this->e($intl->get('cookies.link')) ?></a>.
        </p>
        <div class="row g-3">
            <div class="col-auto">
                <button id="gdprDecline" class="btn btn-secondary">
                    <?= $this->e($intl->get('common.cancel')) ?>
                </button>
            </div>
            <div class="col-auto"> <button id="gdprSet"><?= $this->e($intl->get('cookies.acceptall')) ?></button></div>
        </div>
    </div>

</div>