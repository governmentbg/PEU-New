<?php
/**
 * @var \vakata\views\View $this $this
 * @var ?\site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var callable $asset
 * @var ?bool $success
 * @var ?array $errors
 * @var string $captcha
 * @var string $hash
 * @var string $cspNonce
 * @var ?\vakata\collection\Collection<int,\schema\SubscriptionsEntity> $pages
 * @var string $token
 * @var string $subscribePath
 * @var \vakata\http\Uri $url
 */

?>
<?php
$this->layout(
    'site::html',
    [
        'lang'      => 'bg',
        'title'     => 'Управление на абонаменти'
    ]
);
?>
<?php if ($page) : ?>
    <?= $this->insert(
        'site::header',
        [
            'menu'      => $page->site()->getMenu(1),
            'title'     => 'Управление на абонаменти',
            'homepage'  => $page,
            'page'      => $page
        ]
    ) ?>
<?php endif ?>
<main class="main">
    <div class="container <?= $this->e(!$page ? 'd-flex align-items-center vh-100' : '') ?>">
        <div class="row g-3 my-5">
            <div class="col-md-8">
                <h1>Управление на абонаменти</h1>
                <form id="subscription-form" method="POST" action="<?= $this->e($url($subscribePath)) ?>">
                    <p class="alert alert-success <?= $this->e($success ? '' : 'visually-hidden') ?>">
                        <?= $this->e($intl('subscription.edit.success')) ?>
                    </p>
                    <div class="alert alert-danger <?= $this->e($errors ? '' : 'visually-hidden') ?>">
                        <?php if ($errors) : ?>
                            <?= $this->e($intl('subscription.edit.error')) ?>
                        <?php endif ?>
                    </div>
                    <input type="hidden" name="token" value="<?= $this->e($token) ?>"/>
                    <?php if (isset($pages) && count($pages)) : ?>
                        <p class="fw-bold">Вашите абонаменти:</p>
                        <?php foreach ($pages as $item) : ?>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-control">
                                        <input id="sub_<?= $this->e((string)$item->subscription) ?>" type="checkbox"
                                            name="subscription[<?= $this->e((string)$item->subscription) ?>]"
                                            <?php if ($item->isSubscribed()) : ?>
                                                checked="checked"
                                            <?php endif ?>
                                            >
                                        <label for="sub_<?= $this->e((string)$item->subscription) ?>">
                                            <?= $this->e($item->getPage()->title()) ?>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach ?>
                        <div class="row mt-3">
                            <div class="col-lg-6">
                                <div class="form-control mb-3">
                                    <img class="captcha" id="captcha-image"
                                        src="data:image/png;base64,<?= $this->e($captcha); ?>" />
                                    <input name="captcha" required="required"
                                        placeholder="<?= $this->e($intl('captcha.placeholder')); ?>"/>
                                    <input type="hidden" value="<?= $this->e($hash) ?>" name="hash" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="form-control mb-3">
                                    <button class="u-btn u-btn--s" type="submit">
                                        <?= $this->e($intl('contacts.form.submit')) ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <script nonce="<?= $this->e($cspNonce) ?>">
                            document.getElementById('subscription-form')
                                .addEventListener('submit', async function (e) {
                                    e.preventDefault();
                                    const errorsDiv = document.querySelector('div.alert-danger');
                                    const successDiv = document.querySelector('p.alert-success');
                                    errorsDiv.classList.add('visually-hidden');

                                    const values = new FormData(e.target);
                                    try {
                                        const response = await fetch(
                                            "<?= $this->e($url($subscribePath)) ?>",
                                            {
                                                method: "POST",
                                                body: values,
                                                headers: {
                                                    "X-Requested-With": "XMLHttpRequest"
                                                }
                                            }
                                        );
                                        const result = await response.json();
                                        document.getElementById('captcha-image').src =
                                            'data:image/png;base64,' + result.captcha.image;
                                        document.querySelector('input[name=hash]').value = result.captcha.hash;
                                        document.querySelector('input[name=captcha]').value = '';

                                        if (result.errors) {
                                            errorsDiv.innerHTML = result.errors.join('<br />');
                                            errorsDiv.classList.remove('visually-hidden');
                                        } else {
                                            errorsDiv.classList.add('visually-hidden');
                                            successDiv.classList.remove('visually-hidden');
                                            e.target.add('visually-hidden');
                                        }
                                    } catch (error) {}
                                });
                        </script>
                    <?php else : ?>
                        <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
                    <?php endif ?>
                </form>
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