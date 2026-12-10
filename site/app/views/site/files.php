<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var callable $upload
 * @var callable $formatByteSize
 * @var array<\vakata\files\File> $files
 * @var ?string $title
 */
?>
<?php if (count($files)) : ?>
    <div class="container">
        <div class="widget-area">
            <h2 class="widget-title"><?= $this->e($title ?? $intl('record.files')) ?></h2>
            <div class="documents-container">
                <ul class="document-list">
                    <?php foreach ($files as $file) : ?>
                        <li>
                            <a class="document" href="<?= $this->e($url($upload($file->id()))) ?>">
                                <?= $this->e($file->setting('name') ?? $file->name()) ?>
                                <span>
                                    <?= $this->e(strtoupper($file->ext())) ?>,
                                    <?= $this->e(strtoupper($formatByteSize($file->size()))) ?>,
                                    <?= $this->e($intl('record.files.date')) ?>
                                    <?= $this->e(date('d.m.Y', $file->uploaded())) ?>
                                </span>
                            </a>
                        </li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif ?>