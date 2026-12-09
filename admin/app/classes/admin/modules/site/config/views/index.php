<?php
/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Request $req
 * @var \webadmin\components\html\Form $form
 * @var string $cspNonce
 * @var \vakata\http\Uri $url
 * @var callable (string): string $asset
 * @var \vakata\intl\Intl $intl
 * @var callable (string): mixed $config
 */
?>
<?php $this->layout('webadmin::main'); ?>

<?php $this->start('title') ?>
<div class="ui clearing basic segment">
    <h3 class="ui left floated header permissions-header">
        <i class="cog icon"></i>
        <span class="content"><?= $this->e($intl('config.title')) ?></span>
    </h3>
</div>
<?php $this->stop() ?>

<div class="ui segment config-segment">
    <form class="ui form validate-form main-form" method="post" id="config-form">
        <div class="ui inverted dimmer">
            <div class="content">
                <div class="center">
                    <div class="ui text loader dimmer-message dimmer-message-load">
                        <?= $this->e($intl('common.pleasewait')) ?>
                    </div>
                </div>
            </div>
        </div>
        <?= $this->insert('webadmin::form', [ 'form' => $form ]) ?>
        <div class="ui section divider"></div>
        <div class="ui center aligned orange secondary segment">
            <button class="ui orange icon labeled submit button">
                <i class="save icon"></i> <?= $this->e($intl('common.save')) ?>
            </button>
        </div>
    </form>
</div>
<style nonce="<?= $this->e($cspNonce) ?>">
    .main-form .grid > .row:nth-child(2n):not(.one.column) {
        background: #fafafa;
    }
    .main-form .grid > .row:not(.one.column) {
        border-bottom: 1px dotted #ccc;
    }
</style>