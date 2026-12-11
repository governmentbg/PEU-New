<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\DirectoratesEntity $directorate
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
        'homepage'  => $page->site()->getHomepage(),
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
                'title'         => $directorate->getTitle()
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-12">
                <?= $this->insert(
                    'site::meta',
                    [
                        'created'   => $directorate->getCreated(),
                        'updated'   => $directorate->getUpdated(),
                        'share'     => $page->url() . '/' . $directorate->getUrl()
                    ]
                ) ?>
                <div class="accordion" id="accordionWidget">
                    <?php if ($directorate->getFunctionsText()) : ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    <?= $this->e($intl('directorate.functions')) ?>
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionWidget">
                                <div class="accordion-body">
                                    <?= $directorate->getFunctionsText() ?>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                    <?php if ($directorate->getDirectorText()) : ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    <?= $this->e($intl('directorate.director')) ?>
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionWidget">
                                <div class="accordion-body">
                                    <?= $directorate->getDirectorText() ?>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                    <?php if ($directorate->getEmployeesText()) : ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    <?= $this->e($intl('directorate.employees')) ?>
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionWidget">
                                <div class="accordion-body">
                                <?= $directorate->getEmployeesText() ?>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                    <div class="map my-3 g-3 g-md-4" id="map"></div>
                    <div class="legend-customs">
                        <h2 class="legend-customs__title"><?= $this->e($intl('directorates.legend')) ?></h2>
                        <ul class="u-list">
                            <li>
                                <p class="mb-0 d-flex">
                                    <span class="availability availability--NA me-3"></span>
                                    <span id="serviceAvailabilityNA">
                                        <?= $this->e($intl('directorates.legend.na')) ?></span>
                                </p>
                            </li>
                            <li>
                                <p class="mb-0 d-flex">
                                    <span class="availability availability--X me-3"></span>
                                    <span id="serviceAvailabilityX">
                                        <?= $this->e($intl('directorates.legend.x')) ?></span>
                                </p>
                            </li>
                            <li>
                                <p class="mb-0 d-flex">
                                    <span class="availability availability--X1 me-3"></span>
                                    <span id="serviceAvailabilityX1">
                                        <?= $this->e($intl('directorates.legend.x1')) ?></span>
                                </p>
                            </li>
                            <li>
                                <p class="mb-0 d-flex">
                                    <span class="availability availability--X2 me-3"></span>
                                    <span id="serviceAvailabilityX2">
                                        <?= $this->e($intl('directorates.legend.x2')) ?></span>
                                </p>
                            </li>
                        </ul>
                    </div>
                    <?php if ($items = $directorate->getItems()) : ?>
                        <div class="row mt-5 g-3">
                            <?php foreach ($items as $item) : ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="contact-column">
                                        <h2 class="small-title mb-3">
                                            <?= $this->e($item['title']) ?>
                                        </h2>
                                        <a href="#map" role="button" class="view-on-map target-blank fw-bold"
                                            data-coordinates='<?= $this->e($item["coordinates"]); ?>'
                                            data-label="<?= $this->e($item['title']) ?>">
                                            <?= $this->e($intl('directorates.map.view')) ?>
                                        </a>
                                        <div class="contact-textarea">
                                            <p>
                                                <?= $this->e($intl('directorates.code')) ?>:
                                                <?= $this->e($item['code']) ?>
                                            </p>
                                            <p>
                                                <?= $this->e($intl('directorates.address')) ?>:
                                                <?= $this->e($item['address']) ?>
                                            </p>
                                            <p>
                                                <?= $this->e($intl('directorates.phone')) ?>:
                                                <a href="tel:<?= $this->e(preg_replace('/[^0-9]/', '', $item['phone'])) ?>">
                                                    <?= $this->e($item['phone']) ?>
                                                </a>
                                            </p>
                                            <?php if (strlen(trim($item['fax']))) : ?>
                                                <p>
                                                    <?= $this->e($intl('directorates.fax')) ?>:
                                                    <?= $this->e($item['fax']) ?>
                                                </p>
                                            <?php endif ?>
                                            <p>
                                                <?= $this->e($intl('directorates.mail')) ?>:
                                                <a href="mailto:<?= $this->e($item['mail']) ?>">
                                                    <?= $this->e($item['mail']) ?>
                                                </a>
                                            </p>
                                            <p>
                                                <?= $this->e($intl('directorates.workhours')) ?>:
                                                <?= implode('<br/>', array_map([ $this, 'e'], $item['hours'])); ?>
                                            </p>
                                        </div>
                                        <div class="availability-container">
                                            <h3 class="availability__title"><?= $this->e($intl('directorates.competencies')) ?></h3>
                                            <ul class="u-list">
                                                <li>
                                                    <p class="mb-0 d-flex">
                                                        <span aria-describedby="serviceAvailability<?= $this->e($item['circulation']) ?>"
                                                            class="availability availability--<?= $this->e($item['circulation']) ?> me-3">
                                                        </span>
                                                        <?= $this->e($intl('directorates.circulation')) ?>
                                                    </p>
                                                </li>
                                                <li>
                                                    <p class="mb-0 d-flex">
                                                        <span aria-describedby="serviceAvailability<?= $this->e($item['transit']) ?>"
                                                            class="availability availability--<?= $this->e($item['transit']) ?> me-3">
                                                        </span>
                                                        <?= $this->e($intl('directorates.transit')) ?>
                                                    </p>
                                                </li>
                                                <li>
                                                    <p class="mb-0 d-flex">
                                                        <span aria-describedby="serviceAvailability<?= $this->e($item['special']) ?>"
                                                            class="availability availability--<?= $this->e($item['special']) ?> me-3">
                                                        </span>
                                                        <?= $this->e($intl('directorates.special')) ?>
                                                    </p>
                                                </li>
                                                <li>
                                                    <p class="mb-0 d-flex">
                                                        <span aria-describedby="serviceAvailability<?= $this->e($item['export']) ?>"
                                                            class="availability availability--<?= $this->e($item['export']) ?> me-3">
                                                        </span>
                                                        <?= $this->e($intl('directorates.export')) ?>
                                                    </p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                            <script src="<?= $this->e($asset('assets/leaflet/leaflet.min.js')) ?>"></script>
                            <script nonce="<?= $this->e($cspNonce) ?>">
                                const map = L.map('map');
                                const markers = {};

                                [...document.querySelectorAll('.view-on-map')].map(function (item, index) {
                                    item.addEventListener('click', function (e) {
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

                                            map.setView([ coordinates.lat, coordinates.lng ], 19);
                                        } catch (e) {}
                                    });
                                });

                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    maxZoom: 19,
                                    attribution: '&copy; OpenStreetMap contributors'
                                }).addTo(map);
                                document.querySelector('.view-on-map')
                                    .dispatchEvent(new Event('click'));
                            </script>
                        </div>
                    <?php endif ?>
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
        'bottomMenu' => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenu' => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'       => $page
    ]
) ?>
<?php if ($cli) : ?>
    <script type="index/json">
        <?= json_encode([
            'title'     => htmlspecialchars_decode(strip_tags($directorate->getTitle())),
            'data'      => htmlspecialchars_decode(strip_tags($directorate->content)),
            'module'    => 'directorates',
            'id'        => $directorate->directorate
        ]); ?>
    </script>
<?php endif; ?>
