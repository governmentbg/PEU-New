<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

/**
 * @property int $document
 * @property int $lang
 * @property string $datefor
 * @property string $title
 * @property ?string $content
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property string $created
 * @property ?string $updated
 * @property \vakata\collection\Collection<int,TagsEntity> $tags via document_tags
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,DocumentFilesEntity> $document_files
 */
class DocumentsEntity extends Entity
{
    /**
     * @return array<int,File>
     */
    public function getFiles(): array
    {
        return Collection::from($this->document_files)
            ->map(function (DocumentFilesEntity $item): ?File {
                return $item->uploads->file();
            })
            ->compact()
            ->toArray();
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getDate(): string
    {
        return $this->datefor;
    }
}
