<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\PollsEntity $poll
 * @var ?bool $success
 * @var ?array $errors
 * @var string $captcha
 * @var string $hash
 * @var string $cspNonce
 * @var bool $cli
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
        <?= $this->insert(
            'site::breadcrumb',
            [
                'breadcrumb'    => $page->breadcrumb(),
                'title'         => $poll->getTitle(),
                'subtitle'      => $poll->getDescription()
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-12">
                <?= $this->insert(
                    'site::meta',
                    [
                        'created'   => $poll->getCreated(),
                        'updated'   => $poll->getUpdated(),
                        'share'     => $page->url() . '/' . $poll->getUrl()
                    ]
                ) ?>
                <div class="col-lg-12">
                    <div class="page-content">
                        <?= $poll->getInfoText() ?>
                    </div>
                    <p class="alert alert-success <?= $this->e($success ? '' : 'visually-hidden') ?>">
                        <?= $this->e($intl('polls.success')) ?>
                    </p>
                    <div class="alert alert-danger <?= $this->e($errors ? '' : 'visually-hidden') ?>">
                        <?php if ($errors) : ?>
                            <?= $this->e($intl('polls.error')) ?>
                        <?php endif ?>
                    </div>
                    <form id="poll-form" class="questionnaire-form"
                        action="<?= $this->e($url($page->url() . '/' . $poll->getUrl())) ?>" method="POST">
                        <?php $sections = $poll->getSections(); ?>
                        <?php foreach ($sections as $key => $section) : ?>
                            <div class="poll__section">
                                <?php if ($section->getTitle()) : ?>
                                    <h2 class="page-title mt-5"><?= $this->e($section->getTitle()) ?></h2>
                                <?php endif ?>
                                <?php foreach ($section->getQuestions() as $question) : ?>
                                    <div class="question">
                                        <h2 class="question__title"><?= $this->e($question->getTitle()) ?></h2>
                                        <fieldset
                                            <?php if ($question->type === 1 && $question->multiple && $question->required) : ?>
                                                required="required"
                                            <?php endif ?>
                                        >
                                            <?php if ($question->type === 1) : ?>
                                                <?php foreach ($question->poll_question_answers as $answerKey => $answer) : ?>
                                                    <div class="form-control">
                                                        <input
                                                            id="answer_<?= $this->e($question->question . '_' . $answer->answer); ?>"
                                                            type="<?= $question->multiple ? 'checkbox' : 'radio'; ?>"
                                                            name="answers[<?= $this->e((string) $question->question); ?>]<?= $question->multiple ? '[]' : ''; ?>"
                                                            value="<?= $this->e((string) $answer->answer); ?>"
                                                            <?php if (
                                                                $question->required &&
                                                                (
                                                                    !$question->multiple ||
                                                                    (
                                                                        $question->multiple && $answerKey === 0
                                                                    )
                                                                )
) : ?>
                                                                required="required"
                                                            <?php endif ?>
                                                        />
                                                        <label for="answer_<?= $this->e($question->question . '_' . $answer->answer); ?>">
                                                            <?= $this->e($answer->title); ?>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <textarea
                                                    id="textarea_<?= $this->e((string) $question->question); ?>"
                                                    name="answers[<?= $this->e((string) $question->question); ?>]"
                                                    <?php if ($question->required) : ?>
                                                        required="required"
                                                    <?php endif ?>
                                                ></textarea>
                                                </div>
                                            <?php endif; ?>
                                        </fieldset>
                                        <?php if ($question->comment) : ?>
                                            <div class="form-control">
                                                <label for="comments_<?= $this->e((string) $question->question); ?>">
                                                    <?= $this->e($question->comment); ?>
                                                </label>
                                                <textarea
                                                    id="comments_<?= $this->e((string) $question->question); ?>"
                                                    name="comments[<?= $this->e((string) $question->question); ?>]"
                                                    <?php if ($question->required) : ?>
                                                        required="required"
                                                    <?php endif ?>
                                                ></textarea>
                                            </div>
                                        <?php endif ?>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        <?php endforeach ?>
                        <div class="row mt-5 g-3">
                            <div class="col-lg-6">
                                <div class="form-control mb-3">
                                    <img class="captcha" id="captcha-image" src="data:image/png;base64,<?= $this->e($captcha); ?>" />
                                    <input name="captcha" required="required"
                                        placeholder="<?= $this->e($intl('captcha.placeholder')); ?>"/>
                                    <input type="hidden" value="<?= $this->e($hash) ?>" name="hash" />
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-end mt-5 g-3">
                            <div class="col-auto">
                                <button class="u-btn u-btn--s u-btn--dark">
                                    <?= $this->e($intl('polls.submit')) ?>
                                </button>
                            </div>
                            <?php if ($poll->results) : ?>
                                <div class="col-auto">
                                    <a class="u-btn u-btn--s"
                                        href="<?= $this->e($url($page->url() . '/' . $poll->getUrl() . '/results')) ?>">
                                        <?= $this->e($intl('polls.results')) ?>
                                    </a>
                                </div>
                            <?php endif ?>
                        </div>
                    </form>
                    <?php if ($poll->getEndText()) : ?>
                        <div class="page-content mt-5">
                            <?= $poll->getEndText() ?>
                        </div>
                    <?php endif ?>
                    <script nonce="<?= $this->e($cspNonce) ?>">
                        const errorsDiv = document.querySelector('div.alert-danger');
                        const successDiv = document.querySelector('p.alert-success');
                        const fieldsets = [...document.getElementById('poll-form')
                            .querySelectorAll('fieldset[required="required"]')];

                        fieldsets.map(function (fieldset) {
                            const checkboxes = [...fieldset.querySelectorAll('input[type="checkbox"]')];
                            checkboxes.map(function (checkbox, index) {
                                checkbox.addEventListener('change', function () {
                                    if (this.checked) {
                                        checkboxes[0].removeAttribute('required');
                                    } else {
                                        let value = checkboxes.reduce(function (prev, current) {
                                            return (prev ? 1 : 0) + (current.checked ? 1 : 0);
                                        });
                                        if (!value) {
                                            checkboxes[0].setAttribute('required', 'required');
                                        }
                                    }
                                });
                            });
                        });

                        document.getElementById('poll-form')
                            .addEventListener('submit', async function (e) {
                                e.preventDefault();
                                const values = new FormData(e.target);
                                errorsDiv.classList.add('visually-hidden');
                                successDiv.classList.add('visually-hidden');

                                try {
                                    const response = await fetch(
                                        "<?= $this->e($url($page->url() . '/' . $poll->getUrl())) ?>",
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
                                        fieldsets.map(function (fieldset) {
                                            fieldset.querySelector('input[type="checkbox"]')
                                                .setAttribute('required', 'required');
                                        });
                                    }
                                } catch (error) {}
                            });
                    </script>
                </div>
            </div>
        </div>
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
<?php if ($cli) : ?>
    <script type="index/json">
        <?= json_encode([
            'title'     => htmlspecialchars_decode(strip_tags($poll->getTitle())),
            'data'      => htmlspecialchars_decode(strip_tags($poll->getDescription())),
            'module'    => 'polls',
            'id'        => $poll->poll
        ]); ?>
    </script>
<?php endif; ?>