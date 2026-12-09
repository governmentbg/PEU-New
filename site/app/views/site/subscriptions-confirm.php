<?php
/**
 * @var \vakata\views\View $this $this
 * @var ?\site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var callable $asset
 * @var bool $error
 * @var bool $success
 * @var \vakata\http\Uri $url
 * @var string $token
 * @var string $path
 */
?>
<?php
$this->layout(
    'site::html',
    [
        'lang'      => 'bg',
        'title'     => 'Потвърждаване на абонамент'
    ]
);
?>
<?php if ($page) : ?>
    <?= $this->insert(
        'site::header',
        [
            'menu'      => $page->site()->getMenu(1),
            'title'     => 'Потвърждаване на абонамент',
            'homepage'  => $page,
            'page'      => $page
        ]
    ) ?>
<?php endif ?>
<main class="main">
    <div class="container <?= $this->e(!$page ? 'd-flex align-items-center vh-100' : '') ?>">
        <div class="row g-3 my-5">
            <div class="col-md-8">
                <h1>Потвърждаване на абонамент</h1>
                <?php if ($error) : ?>
                    <p class="alert alert-danger"><?= $this->e($intl('subscriptions.confirm.token.invalid')); ?></p>
                <?php elseif ($success) : ?>
                    <p class="alert alert-success"><?= $this->e($intl('subscriptions.confirm.token.success')); ?></p>
                <?php else : ?>
                    <form method="POST" action="<?= $this->e($url($path)) ?>">
                        <input type="hidden" name="token" value="<?= $this->e($token) ?>"/>
                        <div class="row">
                            <div class="col-auto ms-auto">
                                <div class="form-control mt-3 mb-3">
                                    <button class="u-btn u-btn--s" type="submit">
                                        <?= $this->e($intl('subscriptions.confirm.submit')) ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                <?php endif ?>
            </div>
        </div>
    </div>
</main>
<?php if ($page) : ?>
    <?= $this->insert(
        'site::footer',
        [
            'bottomMenu'    => $page->site()->getMenuByName(1, 'menu_bottom'),
            'footerMenu'    => $page->site()->getMenuByName(1, 'footer'),
            'page'          => $page
        ]
    ) ?>
<?php endif ?>