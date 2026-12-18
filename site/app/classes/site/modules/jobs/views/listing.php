<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\JobsEntity> $jobs
 * @var \webpublic\components\Pagination $pagination
 * @var string $cspNonce
 * @var string $subtitle
 * @var string $firstYear
 * @var string $currentYear
 * @var string $currentMonth
 * @var string $q
 * @var bool $showApprovedCandidates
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
        'page'      => $page,
        'subtitle'  => $subtitle
    ]
) ?>
<main>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <?= $this->insert('site::breadcrumb', [
                'breadcrumb' => $page->breadcrumb(),
                'title' => $page->title(),
                'subtitle' => $subtitle
            ])
?>

        <div class="row">
            <div class="col-lg-8">
                <form action="<?= $this->e($url($page->url())) ?>" method="GET">
                    <div class="row g-3 mb-5">
                        <div class="col-lg-4 page-search__searchInput">
                            <label for="searchInput"><?= $this->e($intl('filters.search.term')) ?></label>
                            <input id="searchInput" class="" type="search" name="q" value="<?= $this->e($q) ?>"
                                placeholder="<?= $this->e($intl('filters.search.placeholder')) ?>">
                        </div>
                        <div class="col-lg-3">
                            <label for="period"><?= $this->e($intl('filters.period')) ?></label>
                            <select name="year" id="period">
                                <?php for ($i = date('Y'); $i >= $firstYear; $i--) : ?>
                                <option value="<?= $this->e(sprintf('%02d', $i)) ?>" name="<?= $i ?>"
                                    <?= $i == $currentYear ? 'selected="selected"' : "" ?>>
                                    <?= $i ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-2 page-search__submit">
                            <button class="u-btn u-btn--dark u-btn--s" type="submit">
                                <?= $this->e($intl('filters.search.submit')) ?>
                            </button>
                        </div>
                    </div>
                </form>
                <div class="documents-container">
                    <?php if ($jobs) : ?>
                    <ul class="document-list">
                        <?php foreach ($jobs as $v) : ?>
                            <?php if ($file = $v->getFile()) : ?>
                        <li>
                                <?php if ($showApprovedCandidates) : ?>
                            <div class="document-block">
                                <div class="document-block__meta">
                                    <div class="u-tag u-tag--light">
                                        <?= $this->e($intl('jobs.inactive')) ?>
                                    </div>
                                </div>
                                <h2 class="document-block__title"><?= $this->e($v->title) ?></h2>
                                <div class="document-block__files">
                                    <div class="row g-3">
                                        <div class="col-lg-6">
                                            <a class="document" href="<?= $this->e($url($upload($file->id()))) ?>">
                                                <?= $this->e($file->setting('name')
                                                    ?? pathinfo($file->name(), PATHINFO_FILENAME)) ?>
                                                <span> 
                                                    <?= $this->e($file->ext()) ?>, 
                                                    <?= $this->e(round($file->size() / 1024, 2) . ' KB') ?>, 
                                                    <?= $this->e(date('d.m.Y', $v->getForDate())) ?> 
                                                </span>
                                            </a>
                                        </div>
                                        <?php if ($approvedCandidates = $v->getApprovedCandidates()) : ?>
                                        <div class="col-lg-6">
                                            <a class="document" 
                                                href="<?= $this->e($url($upload($approvedCandidates->id()))) ?>">
                                                <?= $this->e($approvedCandidates->setting('name')
                                                    ?? pathinfo($approvedCandidates->name(), PATHINFO_FILENAME)) ?>
                                                <span>
                                                    <?= $this->e($approvedCandidates->ext()) ?>, 
                                                    <?= $this->e(
                                                        round($approvedCandidates->size() / 1024, 2) . ' KB'
                                                    ) ?>, 
                                                    <?= $this->e(date('d.m.Y', $approvedCandidates->uploaded())) ?>
                                                </span>
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                                <?php else : ?>
                                <a class="document" href="<?= $this->e($url($upload($file->id()))) ?>">
                                        <?= $this->e($v->title) ?>
                                    <span> 
                                        <?= $this->e($file->ext()) ?>, 
                                        <?= $this->e(round($file->size() / 1024, 2) . ' KB') ?>, 
                                        <?= $this->e(date('d.m.Y', $v->getForDate())) ?> 
                                    </span>
                                </a>
                                <?php endif; ?>

                            
                        </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
                        <?= $this->insert('site::pagination', [ 'pagination' => $pagination ]) ?>
                    <?php else : ?>
                    <p class="alert alert-danger"><?= $this->e($intl('records.none')) ?></p>
                    <?php endif ?>
            </div>
            <?php if (isset($sideMenu) && count($sideMenu)) : ?>
            <aside class="col-lg-4">
                <div class="sidebar">
                    <div class="sidebar-element">
                        <?= $this->insert('site::sidebar', [ 'menu' => $sideMenu, 'active' => $page->url() ]) ?>
                    </div>
                </div>
            </aside>
            <?php endif ?>
        </div>
        
        <div class="row">
            <div class="col-lg-12">
                <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
                    <?= $widget->render() ?>
                <?php endforeach ?>
            </div>
        </div>
    </div>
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