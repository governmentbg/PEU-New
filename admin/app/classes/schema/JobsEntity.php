<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $job
 * @property int $lang
 * @property string $title
 * @property int $upload
 * @property int $hidden
 * @property string $fordate
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property int $status
 * @property ?int $approved_candidates
 * @property \vakata\collection\Collection<int,TagsEntity> $tags via jobs_tags
 * @property ?UploadsEntity $approved_candidates_uploads
 * @property LanguagesEntity $languages
 * @property UploadsEntity $upload_uploads
 */
class JobsEntity extends Entity
{
     public function getTags(): array
    {
        return Collection::from($this->tags)
            ->map(function (TagsEntity $item): int {
                return $item->tag;
            })
            ->toArray();
    }
}
