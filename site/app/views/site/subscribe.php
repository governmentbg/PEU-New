<?php
/**
 * @var \vakata\views\View $this $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \site\components\Page $page
 * @var ?string $success
 * @var ?array $errors
 * @var string $captcha
 * @var string $hash
 * @var string $cspNonce
 * @var string $subscribePath
 */
?>
<p class="alert alert-success <?= $this->e($success === 'submit' ? '' : 'visually-hidden') ?>" id="operation-submit">
    <?= $this->e($intl('subscription.success.submit')) ?>
</p>
<p class="alert alert-success <?= $this->e($success === 'check' ? '' : 'visually-hidden') ?>" id="operation-check">
    <?= $this->e($intl('subscription.success.check')) ?>
</p>
<div class="alert alert-danger <?= $this->e($errors ? '' : 'visually-hidden') ?>">
    <?php if ($errors) : ?>
        <?= $this->e($intl('subscription.error')) ?>
    <?php endif ?>
</div>
<form id="subscription-form" method="POST" action="<?= $this->e($url($subscribePath)) ?>">
    <input type="hidden" name="page" value="<?= $this->e($page->id()) ?>" />
    <input type="hidden" name="lang" value="<?= $this->e($page->language()->lang()) ?>" />
    <div class="form-control">
        <h2><?= $this->e($intl('subscription.title')) ?> <?= $this->e($page->title()) ?></h2>
        <p><?= $this->e($intl('subscription.text')) ?></p>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-control mb-3">
                <label for="mail"><?= $this->e($intl('subscription.name')) ?></label>
                <input id="mail" type="mail" name="mail"
                    maxlength="255" placeholder="<?= $this->e($intl('contacts.form.mail.placeholder')) ?>">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-control mb-3">
                <img class="captcha" id="captcha-image" src="data:image/png;base64,<?= $this->e($captcha); ?>" />
                <input name="captcha" required="required" class="mt-3"
                    placeholder="<?= $this->e($intl('captcha.placeholder')); ?>"/>
                <input type="hidden" value="<?= $this->e($hash) ?>" name="hash" />
                <input type="hidden" value="submit" name="operation" />
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3">
            <div class="form-control mb-3">
                <button class="u-btn u-btn--s" id="subscription-submit" type="submit">
                    <?= $this->e($intl('subscriptions.form.submit')) ?>
                </button>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-control mb-3 text-end">
                <button class="u-btn u-btn--s" id="subscription-check" type="submit">
                    <?= $this->e($intl('subscriptions.form.check')) ?>
                </button>
            </div>
        </div>
    </div>
    <script nonce="<?= $this->e($cspNonce) ?>">
        const form = document.getElementById('subscription-form');
        const operation = document.querySelector('input[name="operation"]')
        form
            .addEventListener('submit', async function (e) {
                e.preventDefault();
                const errorsDiv = document.querySelector('div.alert-danger');
                const successDiv = document.getElementById('operation-' + operation.value);
                const successDivs = document.querySelectorAll('p.alert-success');
                errorsDiv.classList.add('visually-hidden');
                [...successDivs].map(function (item) {
                    item.classList.add('visually-hidden');
                });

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
                        e.target.reset();
                        e.target.add('visually-hidden');
                    }
                } catch (error) {}
            });
        document.getElementById('subscription-check')
            .addEventListener('click', function (e) {
                e.preventDefault();
                operation.value = 'check';
                form.requestSubmit();
            });
        document.getElementById('subscription-submit')
            .addEventListener('click', function (e) {
                e.preventDefault();
                operation.value = 'submit';
                form.requestSubmit();
            });
    </script>
</form>