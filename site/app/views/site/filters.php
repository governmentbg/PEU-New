<?php
/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var string $action
 * @var ?array $params
 */
?>
<?php $params = isset($params) && is_array($params) ? $params : []; ?>

<form action="<?= $this->e($url($action)) ?>" class="page-search">
    <div class="row g-3">
        <div class="col-lg-4 page-search__searchInput">
            <label for="searchInput"><?= $this->e($intl('filters.search.term')) ?></label>
            <input id="searchInput" class="ms-1" type="search" name="term"
                value="<?= $this->e($params['term'] ?? '') ?>"
                placeholder="<?= $this->e($intl('filters.search.placeholder')) ?>">
        </div>
        <div class="col-lg-6">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="dateFromInput page-search__dateInput">
                        <?= $this->e($intl('filters.search.start')) ?>
                    </label>
                    <input id="dateFromInput" class="data-format-input flatpickr-input" type="text" name="start"
                        placeholder="<?= $this->e($intl('filters.date.placeholder')) ?>"
                        value="<?= $this->e(isset($params['start'])
                            ? date('d.m.Y', strtotime($params['start'] ?? 0) ?: 0) : '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="dateToInput page-search__dateInput">
                        <?= $this->e($intl('filters.search.end')) ?>
                    </label>
                    <input id="dateToInput" class="data-format-input flatpickr-input" type="text" name="end"
                        placeholder="<?= $this->e($intl('filters.date.placeholder')) ?>"
                        value="<?= $this->e(isset($params['end'])
                            ? date('d.m.Y', strtotime($params['end'] ?? 0) ?: 0) : '') ?>">
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-2 page-search__submit">
            <button class="u-btn u-btn--dark u-btn--s" type="submit">
                <?= $this->e($intl('filters.search.submit')) ?>
            </button>
        </div>
    </div>
</form>