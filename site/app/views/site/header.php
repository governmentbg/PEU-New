
<?php
/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Menu $menu
 * @var \webpublic\components\Page $homepage
 * @var \site\components\Page $page
 * @var ?string $messagesLink
 * @var ?\schema\MessagesEntity $message
 * @var callable $upload
 * @var callable $asset
 * @var callable $isExternalLink
 */
?>
<?php
/** @var \site\components\Site */
$site = $page->site();

$title = $page->getParam('title');
$subtitle = $page->getParam('subtitle') ?? "";
?>
<?php if (isset($message)) : ?>
    <div id="notice" class="notice" role="alert">
        <div class="notice__container">
            <p>
                <?php if ($messagesLink) : ?>
                    <a href="<?= $this->e($url(rtrim($messagesLink, '/') . '/' . $message->getUrl())) ?>">
                        <?= $this->e($message->getTitle()) ?>
                    </a>
                <?php endif ?>
            </p>
        </div>
        <button id="noticeClose" class="u-btn-close" 
            aria-label="<?= $this->e($intl('затвори съобщението')) ?>"
            title="<?= $this->e($intl('затвори')) ?>"></button>
    </div>
<?php endif ?>
<header>
    <div class="container">
        <div class="row g-0 g-md-3">
            <div class="col-lg-auto col-xl-6">
                <a href="<?= $this->e($url($homepage->url())) ?>" class="brand">
                    <div class="brand__image">
                        <?php if ($page->getLogo()) : ?>
                            <img src="<?= $this->e($url($upload($page->getLogo()))) ?>" 
                                alt="<?= $this->e($subtitle) ?>">
                        <?php endif ?>
                    </div>
                    <div class="brand__title">
                        <?php if (isset($title)) : ?>
                            <span class="brand__name"><?= $this->e($title) ?></span>
                        <?php endif ?>
                        <?php if (isset($subtitle)) : ?>
                            <span class="brand__subtitle"><?= $this->e($subtitle) ?></span>
                        <?php endif ?>
                    </div>
                </a>
            </div>
            <div class="col-lg-auto col-xl-6 toggle-vissibillity">
                <div class="header-info-area">
                    <div class="brand-nra">
                        <div class="brand-nra__image" aria-hidden="true">
                            <?php if ($page->getLogoRight()) : ?>
                                <img src="<?= $this->e($url($upload($page->getLogoRight()))) ?>" 
                                    alt="<?= $this->e($subtitle) ?>">
                            <?php endif ?>
                        </div>
                        <div class="brand-nra__title">
                            <a href="<?= $this->e($url($homepage->url())) ?>">
                                <?= $this->e($intl('header.information_center')) ?>
                            </a>
                            <?php $phones = preg_split('#;#', $page->getParam('phone') ?? "") ?: []; ?>
                            <?php foreach ($phones as $phone) : ?>
                            <a href="tel:<?= $this->e(trim($phone)) ?>">
                                <?= $this->e($phone) ?>
                            </a>
                            <?php endforeach; ?>
                            <?php if ($page->getParam('mail')) : ?>
                                <a href="mailto:<?= $this->e($page->getParam('mail')) ?>">
                                    <?= $this->e($page->getParam('mail')) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <nav class="main-nav navbar">
        <div class="container-fluid w-100">
            <div class="row justify-content-between">
                <?php if (count($menu)) : ?>
                    <div class="col-auto separator me-auto">
                        <button class="main-nav__hamburger" data-bs-toggle="collapse" data-bs-target="#mainNav"
                            aria-controls="mainNav" aria-expanded="false"
                                aria-label="<?= $this->e($intl('menu.toggle')) ?>">
                            <span><?= $this->e($intl('menu.content')) ?></span>
                        </button>
                        <div class="collapse navbar-collapse" id="mainNav">
                            <button id="mainNavClose" class="u-btn-close"
                                aria-label="<?= $this->e($intl('menu.close')) ?>">
                            </button>
                            <div class="main-nav__container">
                                <ul class="main-nav__list">
                                    <?php foreach ($menu as $item) : ?>
                                        <li class="main-nav__item">
                                            <?php if ($item->hasChildren()) : ?>
                                                <?= $this->insert('site::menu_inner', [ 'menu' => $item ]) ?>
                                            <?php else : ?>
                                                <a href="<?= $this->e($url($item->url())) ?>" class="main-nav__link">
                                                    <?= $this->e($item->text()) ?>
                                                </a>
                                            <?php endif ?>
                                        </li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif ?>
                <div class="col-auto toggle-vissibillity">
                    <div>
                        <a href="#" class="brand">
                            <div class="brand__image">
                                <?php if ($page->getLogoRight()) : ?>
                                    <img src="<?= $this->e($url($upload($page->getLogoRight()))) ?>"
                                        alt="">
                                <?php endif ?>
                            </div>
                            <div class="brand__title">
                                <?php if (isset($title)) : ?>
                                    <span class="brand__name"><?= $this->e($title) ?></span>
                                <?php endif ?>
                                <?php if (isset($subtitle)) : ?>
                                    <span class="brand__subtitle"><?= $this->e($subtitle) ?></span>
                                <?php endif ?>
                            </div>
                        </a>
                    </div>
                </div>
                <?php if ($top = $page->menu('menu_top')) : ?>
                    <div class="col-auto separator ms-auto">
                        <div class="more-nav">
                            <button class="more-nav__toggler" aria-label="<?= $this->e('topmenu.title') ?>"
                                aria-expanded="false"></button>
                            <ul class="more-nav__list">
                                <?php foreach ($top as $item) : ?>
                                    <li>
                                        <a href="<?= $this->e($url($item->url())) ?>"
                                            <?php if ($isExternalLink($item->url())) : ?>
                                                target="_blank"
                                            <?php endif ?>
                                        >
                                            <?= $this->e($item->text()) ?>
                                        </a>
                                    </li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    </div>
                <?php endif ?>
                <div class="col-auto">
                    <div class="search-lang">
                        <div class="top-search">
                            <button class="top-search-toggle" aria-label="open search" aria-expanded="false"
                                title="<?= $this->e($intl('header.menu.search')) ?>">
                            </button>
                            <form id="topSarch" class="top-search__form" method="GET"
                                action="<?= $this->e($url($page->language()->code() . '/search')) ?>">
                                <label for="topSearshInput" class="visually-hidden">
                                    <?= $this->e($intl('search.title')) ?>
                                </label>
                                <input id="topSearshInput" class="form-control" type="search" name="term"
                                    placeholder="<?= $this->e($intl('search.placeholder')) ?>" aria-label="Search">
                                <button class="search__btn" type="submit">
                                    <?= $this->e($intl('search.title')) ?>
                                </button>
                            </form>
                        </div>
                        <?php
                        /**
                         * @var ?\webpublic\components\MenuItem $translation
                         */
                        ?>
                        <?php
                            $translation = $page->translations()
                                ->getIterator()[$page->language()->lang() === 1 ? 1 : 0] ?? null;
                        ?>
                        <?php if ($translation) : ?>
                            <a href="<?= $this->e($url($translation->url())); ?>" class="lng-toggle">
                                <span class="visually-hidden">
                                    <?= $this->e(
                                        $intl('site.' . ($page->language()->lang() === 1 ? 'en' : 'bg'))
                                    ); ?>
                                </span>
                            </a>
                        <?php endif ?>
                        <button class="a11y-tools__button" aria-expanded="false" 
                            title="<?= $this->e($intl('header.menu.a11y')) ?>"
                            aria-label="<?= $this->e($intl('header.show_hide_a11y_tools')) ?>"></button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>