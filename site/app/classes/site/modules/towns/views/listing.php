<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\TownsEntity> $towns
 * @var string $content
 * @var string $cspNonce
 * @var callable $asset
 * @var \webpublic\components\Pagination $pagination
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
                <div class="map my-3 g-3 g-md-4" id="map"></div>
                <div class="page-content"><?= $content ?></div>
                <div class="row mt-5 g-3">
                    <?php foreach ($towns as $item) : ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="contact-column">
                                <h2 class="small-title mb-3">
                                    <a href="<?= $this->e($url($page->url() . '/' . $item->getUrl())) ?>">
                                        <?= $this->e($item->getTitle()) ?>
                                    </a>
                                </h2>
                                <a class="target-blank fw-bold map-item" href="#"
                                    data-label="<?= $this->e($item->getTitle()) ?>"
                                    data-coordinates='<?= $this->e($item->coordinates); ?>'>
                                    <?= $this->e($intl('towns.map.button')) ?>
                                </a>
                                <div class="contact-textarea">
                                    <p>
                                        <?php if ($item->getMayor()) : ?>
                                            <?= $this->e($intl('towns.major')) ?>: <?= $this->e($item->getMayor()) ?>
                                            <br/>
                                        <?php endif ?>
                                        <?php if (count($phones = $item->getPhones())) : ?>
                                            <?= $this->e($intl('towns.phone')) ?>:
                                            <?php foreach ($phones as $phone) : ?>
                                                <a href="tel:<?= $this->e($phone) ?>">
                                                    <?= $this->e($phone) ?>
                                                </a><br/>
                                            <?php endforeach ?>
                                        <?php endif ?>
                                        <?php if (count($mails = $item->getMails())) : ?>
                                            <?= $this->e($intl('towns.mail')) ?>:
                                            <?php foreach ($mails as $mail) : ?>
                                                <a href="mailto:<?= $this->e(trim($mail)) ?>">
                                                    <?= $this->e($mail) ?>
                                                </a><br/>
                                            <?php endforeach ?>
                                        <?php endif ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
                <?php if (count($towns)) : ?>
                    <script src="<?= $this->e($asset('assets/leaflet/leaflet.min.js')) ?>"></script>
                    <script nonce="<?= $this->e($cspNonce) ?>">
                        const map = L.map('map');
                        const markers = {};

                        [...document.querySelectorAll('.map-item')].map(function (item, index) {
                            item.addEventListener('click', function (e) {
                                e.preventDefault();
                                try {
                                    const coordinates = JSON.parse(item.dataset.coordinates);
                                    const label = item.dataset.label;

                                    [...Object.keys(markers)].map(function (marker) {
                                        map.removeLayer(markers[marker]);
                                    });
                                    markers[index] = L.marker([ coordinates.lat, coordinates.lng ])
                                        .addTo(map)
                                        .bindPopup(label)
                                        .openPopup();

                                    map.setView([ coordinates.lat, coordinates.lng ], 13);
                                } catch (e) {}
                            });
                        });

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(map);
                        document.querySelector('.map-item')
                            .dispatchEvent(new Event('click'));
                    </script>
                <?php endif ?>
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