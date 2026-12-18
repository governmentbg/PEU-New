<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var string $content
 * @var \vakata\intl\Intl $intl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var ?\webpublic\components\Menu $sideMenu
 * @var ?string $contacts
 * @var ?string $location
 * @var ?string $phone
 * @var ?string $phoneText
 * @var ?bool $success
 * @var ?array $errors
 * @var string $captcha
 * @var string $hash
 * @var string $cspNonce
 * @var array<int,array{title:string,mail:string}> $mails
 */
?>
<?php
$this->layout(
    'site::html',
    [ 'title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss') ]
)
?>
<h1 class="visually-hidden"><?= $this->e($page->title()) ?></h1>
<?= $this->insert(
    'site::header',
    [
        'menu'      => $page->menu(),
        'title'     => $page->site()->name(),
        'homepage'  => $page->site()->getHomepage($page->language()->lang()),
        'page'      => $page
    ]
) ?>
<main>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <?= $this->insert('site::breadcrumb', [ 'breadcrumb' => $page->breadcrumb(), 'title' => $page->title() ]) ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <?php if (isset($contacts)) : ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="contact-column">
                                <h2 class="small-title"><?= $this->e($intl('contacts.contacts')) ?></h2>
                                <?= $contacts ?>
                            </div>
                        </div>
                    <?php endif ?>
                    <?php if (isset($location)) : ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="contact-column">
                                <h2 class="small-title"><?= $this->e($intl('contacts.location')) ?></h2>
                                <div class="contact-textarea">
                                    <?= $location ?>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                    <?php if (isset($phone)) : ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="blue-notice">
                                <h2 class="small-title"><?= $this->e($intl('contacts.phone')) ?></h2>
                                <a class="text-big-xl" href="<?= $this->e($phone) ?>">
                                    <?= $this->e($phoneText ?? $phone) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
        <?php if (count($mails)) : ?>
            <h2 class="page-title"><?= $this->e($intl('contacts.form')) ?></h2>
            <hr>
            <p class="alert alert-success <?= $this->e($success ? '' : 'visually-hidden') ?>">
                <?= $this->e($intl('contacts.success')) ?>
            </p>
            <div class="alert alert-danger <?= $this->e($errors ? '' : 'visually-hidden') ?>">
                <?php if ($errors) : ?>
                    <?= $this->e($intl('contacts.error')) ?>
                <?php endif ?>
            </div>
            <form id="contactForm" method="POST" action="<?= $this->e($url($page->url())) ?>">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-control mb-3">
                            <label for="names"><?= $this->e($intl('contacts.form.name')) ?></label>
                            <input id="names" type="text" name="name"
                                maxlength="255" placeholder="<?= $this->e($intl('contacts.form.name.placeholder')) ?>">
                            </div>
                        <div class="form-control mb-3">
                            <label for="mail"><?= $this->e($intl('contacts.form.mail')) ?></label>
                            <input id="mail" type="email" name="mail"
                                maxlength="255"
                                placeholder="<?= $this->e($intl('contacts.form.mail.placeholder')) ?>" required>
                        </div>
                        <div class="form-control mb-3">
                            <label for="tel"><?= $this->e($intl('contacts.form.phone')) ?></label>
                            <input id="tel" type="tel" name="phone"
                                maxlength="10"
                                placeholder="<?= $this->e($intl('contacts.form.phone.placeholder')) ?>" required>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-control mb-3">
                            <label for="recipient"><?= $this->e($intl('contacts.form.recipient')) ?></label>
                            <select id="recipient" name="recipient" required>
                                <option value=""><?= $this->e($intl('contacts.form.recipient.choose')) ?></option>
                                <?php foreach ($mails as $mail) : ?>
                                    <option value="<?= $this->e($mail['mail']) ?>">
                                        <?= $this->e($mail['title']) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="form-control mb-3">
                            <label for="textarea"><?= $this->e($intl('contacts.form.content')) ?></label>
                            <textarea id="textarea" name="content" maxlength="1500"
                                placeholder="<?= $this->e($intl('contacts.form.content.placeholder')) ?>" required>
                            </textarea>
                        </div>
                    </div>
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
                    <div class="col-auto ms-auto">
                        <div class="form-control mb-3">
                            <button class="u-btn u-btn--s" type="submit">
                                <?= $this->e($intl('contacts.form.submit')) ?>
                            </button>
                        </div>
                    </div>
                </div>
                <script nonce="<?= $this->e($cspNonce) ?>">
                    document.getElementById('contactForm')
                        .addEventListener('submit', async function (e) {
                            e.preventDefault();
                            const errorsDiv = document.querySelector('div.alert-danger');
                            const successDiv = document.querySelector('p.alert-success');
                            errorsDiv.classList.add('visually-hidden');

                            const values = new FormData(e.target);
                            try {
                                const response = await fetch(
                                    "<?= $this->e($url($page->url())) ?>",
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
                </script>
            </form>
        <?php endif ?>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
</main>

<?= $this->insert(
    'site::footer',
    [
        'bottomMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenuTop' => $page->site()->getMenuByName($page->language()->lang(), 'footer_menu_top'),
        'footerMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'          => $page
    ]
) ?>