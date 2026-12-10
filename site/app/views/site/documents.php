<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var callable $upload
 * @var callable $formatByteSize
 * @var array<\vakata\files\File> $files
 */
?>
<?php if (count($files)) : ?>
    <div class="container">
        <div class="row g-3">
            <?php foreach ($files as $file) : ?>
                <div class="col-md-4">
                    <a class="document" href="<?= $this->e($url($upload($file->id()))) ?>">
                        <?= $this->e($file->setting('name') ?? $file->name()) ?>
                        <span>
                            <?= $this->e(strtoupper($file->ext())) ?>,
                            <?= $this->e(strtoupper($formatByteSize($file->size()))) ?>,
                            <?= $this->e($intl('record.files.date')) ?>
                            <?= $this->e(date('d.m.Y', $file->uploaded())) ?>
                        </span>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </div>
<?php endif ?>