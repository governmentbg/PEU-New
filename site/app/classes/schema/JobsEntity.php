<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\files\File;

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
    public function getForDate(): int
    {
        return (int) strtotime($this->fordate);
    }
    public function getFile(): ?File
    {
        return $this->upload_uploads->file();
    }
    public function getApprovedCandidates(): ?File
    {
        return $this->approved_candidates_uploads?->file();
    }
}
