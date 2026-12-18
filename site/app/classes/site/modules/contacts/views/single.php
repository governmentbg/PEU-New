<?php
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $upload
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\TownsEntity $town
 * @var array $towns
 * @var \vakata\collection\Collection<int,\schema\ContactsEntity> $contacts
 * @var bool $cli
 * @var string $mapcontent
 * @var string $cspNonce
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
    <div class="container">
        <?= $this->insert(
            'site::breadcrumb',
            [
                'breadcrumb'    => $page->breadcrumb(),
                'title'         => $town->name
            ]
        ) ?>

        <div class="row">
            <div class="col-lg-12">
                <div class="map my-3 g-3 g-md-4" id="map">map</div>

                <div class="page-content">
                    <p><?= $this->e($mapcontent) ?></p>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6 col-lg-4">
                        <label for="select1"><?= $this->e($intl('contacts.settlements.regional_structure')) ?></label>
                        <select name="structure" id="select1">
                            <?php foreach ($towns as $v) : ?>
                            <option value="<?= $this->e((string)$v['town']) ?>" 
                                <?= $v['town'] == $url->getSegment(2) ? 'selected="selected"' : ""?>>
                                <?= $this->e($v['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row g-3 g-lg-5">
                    <?php foreach ($contacts as $v) : ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="contact-column">
                            <h2 class="small-title mb-3 fs-4"><?= $this->e($v->getTitle()) ?></h2>
                            <a href="#map" role="button" class="view-on-map target-blank fw-bold " 
                                data-id="marker-<?= $this->e((string)$v->contact) ?>" 
                                data-lat="<?= $this->e($v->getCoordinates()['lat'] ?? 0) ?>" 
                                data-lng="<?= $this->e($v->getCoordinates()['lng'] ?? 0) ?>" 
                                data-popup="<?= $this->e($v->getTitle()) ?>">
                                <?= $this->e($intl('contacts.settlements.see_on_the_map')) ?>
                            </a>
                            <div class="contact-textarea">
                                <?php if(!empty($v->description)) : ?>
                                <p>
                                    <?= $this->e($v->getDescription()) ?>
                                </p>
                                <?php endif; ?>
                                <?php if (count($v->getAddress())) : ?>
                                <p>
                                    <strong><?= $this->e($intl('contacts.settlements.address')) ?>:</strong> 
                                    <?= implode('<br> ', $v->getAddress());?>
                                </p>
                                <?php endif; ?>
                                <?php if (count($v->getPhones())) : ?>
                                <p>
                                    <strong><?= $this->e($intl('contacts.settlements.phone')) ?>:</strong> 
                                    <?= implode('<br> ', $v->getPhones());?>
                                </p>
                                <?php endif; ?>
                                <?php if (count($v->getEmails())) : ?>
                                <p>
                                    <strong><?= $this->e($intl('contacts.settlements.email')) ?>:</strong> 
                                    <?= $this->e(implode(', ', $v->getEmails()));?>
                                </p>
                                <?php endif; ?>
                                <?php if (count($v->getWorktime())) : ?>
                                <p>
                                    <strong><?= $this->e($intl('contacts.settlements.worktime')) ?>:</strong>
                                    <?= implode('<br> ', $v->getWorktime());?>
                                </p>
                                <?php endif; ?>
                            </div>
                            <?php if (count($v->getLinks())) : ?>
                            <div class="availability-container mt-4">
                                <ul class="u-list">
                                    <?php foreach ($v->getLinks() as $l) : ?>
                                    <li>
                                        <a href="<?= $this->e($l['link']) ?>" class="u-link-cube mb-1 fs-6">
                                            <?= $this->e($l['name']) ?>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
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
<?php if ($cli) : ?>
    <script type="index/json">
        <?= json_encode([
            'title'     => htmlspecialchars_decode(strip_tags($town->getTitle())),
            'module'    => 'contacts',
            'id'        => $town->town
        ]); ?>
    </script>
<?php endif; ?>


<?php $this->start('head') ?>
<link rel="stylesheet" href="<?= $this->e($asset('assets/leaflet/leaflet.min.css')) ?>" />
<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script src="<?= $this->e($asset('assets/leaflet/leaflet.min.js')) ?>"></script>
<script nonce="<?= $this->e($cspNonce) ?>">
    document.getElementById('select1').addEventListener('change', function () {
        const selectedValue = this.value;

        if (selectedValue) {
            window.location.href = '<?= $this->e($url($page->url() . '/')) ?>'+selectedValue;
        }
    });

    const map = L.map('map').setView([
        <?= $this->e($town->getCoordinates()['lat']) ?>, 
        <?= $this->e($town->getCoordinates()['lng']) ?>], 13);
    const viewLinks = document.querySelectorAll('.view-on-map');
    const markerList = {}

    const createPins = () => {
        viewLinks.forEach(link => {
            const lat = link.getAttribute('data-lat');
            const lng = link.getAttribute('data-lng');
            const info = link.getAttribute('data-popup');
            const markerId = link.getAttribute('data-id');

            markerList[markerId] = L.marker([lat, lng])
                .addTo(map)
                .bindPopup(info);
        })
    }

    const handleMapJump = (e) => {
        const markerId = e.currentTarget.getAttribute('data-id');

        if (markerList[markerId]) {
            map.setView(markerList[markerId].getLatLng(), 18);
            markerList[markerId].openPopup();
        }
    }

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
    }).addTo(map);

    createPins();

    viewLinks.forEach(link => {
        link.addEventListener('click', handleMapJump);
    });
</script>
<?php $this->stop(); ?>