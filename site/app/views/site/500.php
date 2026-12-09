<?php
/**
 * @var \vakata\views\View $this $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var callable $asset
 */
?>
<?php
$this->layout(
    'site::html',
    [
        'lang'      => 'bg',
        'title'     => 'Сървърна грешка',
        'errorPage' => true
    ]
);
?>
<main class="main">
    <div class="container d-flex align-items-center vh-100">
        <div class="row g-3 my-5">
            <div class="col-md-4">
                <div class="error-image d-flex justify-content-center">
                    <img src="<?= $this->e($asset('assets/images/svg/error-500.svg')) ?>" alt="error 500 image">
                </div>
            </div>
            <div class="col-md-8">
                <h1>Нещо се счупи</h1>
                <p class="fw-bold">Вината не е у Вас. Изглежда нещо не е наред с нашата система. Няма място за
                    притеснение – екипът ни работи, за да отстрани проблема възможно най-скоро.</p>
                <p>Моля, опитайте отново след няколко минути.</p>
                <small>500 Internal server error</small>
            </div>
        </div>
    </div>
</main>
