<?php
/**
 * @var \vakata\views\View $this
 * @var \webadmin\components\html\Field $field
 * @var \vakata\intl\Intl $intl
 * @var string $cspNonce
 */
?>
 <?php if (strlen($field->getOption('label', ''))) : ?>
    <h4><?= $this->e($field->getOption('label')); ?></h4>
<?php endif; ?>
<?php $ids = []; ?>
<?php foreach ($field->getOption('values', []) as $item) : ?>
    <?php $id = 'bar_' . md5($field->getName('') . microtime() . rand(0, 100)); ?>
    <?php $ids[] = $id; ?>
    <div class="ui segment">
        <?= $this->e($item['label']); ?> (<?= $this->e($item['count']); ?> бр. / <?= $this->e($item['value']); ?>%)
        <div class="ui bottom attached progress" id="<?= $this->e($id); ?>"
            data-percent="<?= $this->e($item['value']); ?>">
            <div class="blue bar">
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script nonce="<?= $this->e($cspNonce); ?>">
    $('<?= $this->e(
            implode(
                ',',
                array_map(
                    function (string $item) {
                        return '#' . $item;
                    },
                    $ids
                )
            )
        ); ?>').progress();
</script>