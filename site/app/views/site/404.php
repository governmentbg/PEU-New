<?php
/**
 * @var \vakata\views\View $this $this
 * @var ?\site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var callable $asset
 */
?>
<?php
$this->layout(
    'site::html',
    [
        'lang'      => 'bg',
        'title'     => 'Страницата не е намерена',
        'errorPage' => true
    ]
);
?>
<?php if ($page) : ?>
    <?= $this->insert(
        'site::header',
        [
            'menu'      => $page->site()->getMenu(1),
            'title'     => 'Страницата не е намерена',
            'homepage'  => $page,
            'page'      => $page
        ]
    ) ?>
<?php endif ?>
<main class="main">
    <div class="container <?= $this->e(!$page ? 'd-flex align-items-center vh-100' : '') ?>">
        <div class="row g-3 my-5">
            <div class="col-md-4">
                <div class="error-image d-flex justify-content-center">
                    <img src="<?= $this->e($asset('assets/images/svg/error-500.svg')) ?>" alt="error 500 image">
                </div>
            </div>
            <div class="col-md-8">
                <h1>Тази страница не съществува</h1>
                <p class="fw-bold">Ето няколко от най-често срещаните причини за това:</p>
                <ul>
                    <li>Грешно въведен адрес</li>
                    <li>Грешка при копиране на адреса</li>
                    <li>Непълен адрес</li>
                    <li>Преместено съдържание</li>
                    <li>Изтрита страница</li>
                </ul>
                <p class="fw-bold">Моля, използвайте менюто, за да потърсите съдържанието, което Ви интересува.</p>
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