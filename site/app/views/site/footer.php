<?php
/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var callable $asset
 * @var ?\webpublic\components\Menu $bottomMenu
 * @var ?\webpublic\components\Menu $footerMenu
 * @var ?\webpublic\components\Menu $footerMenuTop
 * @var string $title
 * @var \site\components\Page $page
 */
?>
<footer class="footer">
    <div class="container-fluid">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="pe-md-5">
                        <?php if ($page->getParam('title')) : ?>
                            <h2 class="footer-title mt-3"><?= $this->e($page->getParam('title')) ?></h2>
                        <?php endif ?>
                        <?php if ($page->getParam('address')) : ?>
                            <p><?= $this->e($page->getParam('address')) ?></p>
                        <?php endif ?>
                        <?php if ($page->getParam('phone')) : ?>
                            <?php $phones = preg_split('#;#', $page->getParam('phone')) ?: []; ?>
                            <p>
                                <?= $this->e($intl('site.phone.text')) ?>
                                <?php foreach ($phones as $phone) : ?>
                                <a href="tel:<?= $this->e(trim($phone)) ?>">
                                    <?= $this->e($phone) ?>
                                </a>
                                <?php endforeach; ?>
                            </p>
                        <?php endif ?>
                        <?php if ($page->getParam('mail')) : ?>
                            <p>
                                <?= $this->e($intl('site.mail.text')) ?>
                                <a href="mailto:<?= $this->e($page->getParam('mail')) ?>">
                                    <?= $this->e($page->getParam('mail')) ?>
                                </a>
                            </p>
                        <?php endif; ?>
                        <?php if ($page->getParam('coordinates')) : ?>
                            <p>
                                <?= $this->e($page->getParam('coordinates')) ?>
                            </p>
                        <?php endif ?>

                        <div class="footer-social">
                            <nav aria-label="social netwoorsk">
                                <ul class="social-list">
                                    <li>
                                        <a href="<?= $this->e($intl('socials.facebook_url')) ?>" 
                                            class="social-link social-link--facebook">
                                            <span class="visually-hidden">facebook</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= $this->e($intl('socials.linkedin_url')) ?>"
                                            class="social-link social-link--lin">
                                            <span class="visually-hidden">linkedin</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= $this->e($intl('socials.youtube_url')) ?>" 
                                            class="social-link social-link--yt">
                                            <span class="visually-hidden">youtube</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="footer-col col-md-4">
                    <?php if (isset($bottomMenu)) : ?>
                        <ul class="footer-list">
                            <?php foreach ($bottomMenu as $item) : ?>
                                <li>
                                    <a href="<?= $this->e($url($item->url())) ?>" target="_blank" rel="norefferer">
                                        <?= $this->e($item->text()) ?>
                                    </a>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    <?php endif ?>
                </div>
                <?php if (isset($page) && $page->getParam('contacts')) : ?>
                    <div class="col-md-4">
                        <a class="footer-notice"
                            href="<?= $this->e($url($page->getParam('contacts'))) ?>">
                            <?= $this->e($intl('site.signals')) ?>
                        </a>
                    </div>
                <?php endif ?>
            </div>
            <hr>
            <?php if (isset($footerMenuTop)) : ?>
                <?php
                    $chunkSize = ceil((int)$footerMenuTop->count() / 3);
                    $menus = array_chunk($footerMenuTop->toArray(), $chunkSize);
                ?>
            <div class="row g-3">
                <?php foreach ($menus as $m) : ?>
                      <div class="col-md-6 col-lg-4">
                        <ul class="u-list">
                        <?php foreach ($m as $item) : ?>
                        <li>
                            <a href="<?= $this->e($url($item['url'])) ?>" class="my-0">
                                <?= $this->e($item['text']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
            <hr>
            <?php endif; ?>
        </div>
    </div>
    <div class="container-fluid">
        <div class="container">
            <?php if (isset($footerMenu)) : ?>
                <div class="row">
                    <?php foreach ($footerMenu as $item) : ?>
                        <div class="col-md-3">
                            <a href="<?= $this->e($url($item->url())) ?>"><?= $this->e($item->text()) ?></a>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
            <p class="credentials mt-3 mb-0">
                © <?= $this->e(date('Y') . ' ' . ($page->getParam('title') ?? '') . '. ' . $intl('site.copyright')) ?>
            </p>
        </div>
    </div>
</footer>