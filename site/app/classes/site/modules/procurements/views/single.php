<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\ProcurementsEntity $procurement
 * @var bool $cli
 */
?>
<?php
$this->layout(
    'site::html',
    [ 'title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss') ]
)
?>
<h1 class="visually-hidden"><?= $this->e($procurement->getTitle()) ?></h1>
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
                'title'         => $procurement->getTitle()
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="e-services">
                    <div class="row d-none d-lg-flex">
                        <div class="col-md-6 col-lg-3">
                            <h3 class="table-th"><?= $this->e($intl('procurements.date')) ?></h3>
                        </div>
                        <div class="col-md-6 col-lg-5">
                            <h3 class="table-th"><?= $this->e($intl('procurements.title')) ?></h3>
                        </div>
                        <div class="col-6 col-lg-2">
                            <h3 class="table-th"><?= $this->e($intl('procurements.type')) ?></h3>
                        </div>
                        <div class="col-6 col-lg-2">
                            <h3 class="table-th"><?= $this->e($intl('procurements.status')) ?></h3>
                        </div>
                    </div>
                    <ul class="e-services__list">
                        <li>
                            <div class="e-service">
                                <div class="row g-3">
                                    <div class="col-6 mobile-vissible">
                                        <h3 class="table-th"><?= $this->e($intl('procurements.date')) ?></h3>
                                    </div>
                                    <div class="col-6 col-lg-3">
                                        <time datetime="<?= $this->e(date('Y-m-d', $procurement->getDate())) ?>">
                                            <?= $this->e($intl->date('short', $procurement->getDate())) ?>
                                        </time>
                                    </div>
                                    <div class="col-6 mobile-vissible">
                                        <h3 class="table-th"><?= $this->e($intl('procurements.title')) ?></h3>
                                    </div>
                                    <div class="col-6 col-lg-5">
                                        <p><?= $this->e($procurement->getDescription()); ?></p>
                                    </div>
                                    <div class="col-6 mobile-vissible">
                                        <h3 class="table-th"><?= $this->e($intl('procurements.type')) ?></h3>
                                    </div>
                                    <div class="col-6 col-lg-2"><?= $this->e($procurement->getType()) ?></div>
                                    <div class="col-6 mobile-vissible">
                                        <h3 class="table-th"><?= $this->e($intl('procurements.status')) ?></h3>
                                    </div>
                                    <div class="col-6 col-lg-2"><?= $this->e($procurement->getStatus()) ?></div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="table-wrapper">
                    <table class="table-even-odd w-100">
                        <tbody>
                            <?php if ($procurement->number) : ?>
                                <tr>
                                    <th scope="row" class="table-th col-6">
                                        <?= $this->e($intl('procurements.number')) ?>
                                    </th>
                                    <td class="col-6"><?= $this->e($procurement->number) ?></td>
                                </tr>
                            <?php endif ?>
                            <?php if ($procurement->end_term) : ?>
                                <tr>
                                    <th scope="row" class="table-th col-6">
                                        <?= $this->e($intl('procurements.end_term')) ?>
                                    </th>
                                    <td class="col-6"><?= $this->e($procurement->end_term) ?></td>
                                </tr>
                            <?php endif ?>
                            <?php if ($procurement->open_place) : ?>
                                <tr>
                                    <th scope="row" class="table-th col-6">
                                        <?= $this->e($intl('procurements.open_place')) ?>
                                    </th>
                                    <td class="col-6"><?= $this->e($procurement->open_place) ?></td>
                                </tr>
                            <?php endif ?>
                            <?php if ($procurement->open_date) : ?>
                                <tr>
                                    <th scope="row" class="table-th col-6">
                                        <?= $this->e($intl('procurements.open_date')) ?>
                                    </th>
                                    <td class="col-6">
                                        <?= $this->e(date('d.m.Y H:i', strtotime($procurement->open_date))) ?>
                                    </td>
                                </tr>
                            <?php endif ?>
                            <?php if ($procurement->subject) : ?>
                                <tr>
                                    <th scope="row" class="table-th col-6">
                                        <?= $this->e($intl('procurements.subject')) ?>
                                    </th>
                                    <td class="col-6"><?= $this->e($procurement->subject) ?></td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
                <div><?= $procurement->content ?></div>
                <hr />
                <?= $this->insert('site::files', [ 'files' => $procurement->getFiles() ]) ?>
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
        'bottomMenu' => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenu' => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'       => $page
    ]
) ?>
<?php if ($cli) : ?>
    <script type="index/json">
        <?= json_encode([
            'title'     => htmlspecialchars_decode(strip_tags($procurement->getTitle())),
            'data'      => htmlspecialchars_decode(strip_tags($procurement->content)),
            'module'    => 'procurements',
            'id'        => $procurements->procurement,
            'fordate'   => $procurement->datefor
        ]); ?>
    </script>
<?php endif; ?>
