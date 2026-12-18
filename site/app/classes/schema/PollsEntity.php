<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $poll
 * @property int $lang
 * @property string $title
 * @property string $description
 * @property ?string $info_text
 * @property string $success_text
 * @property int $results
 * @property int $show_title
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property string $created
 * @property ?string $updated
 * @property LanguagesEntity $languages
 * @property \vakata\collection\Collection<int,PollAnsweredEntity> $poll_answered
 * @property \vakata\collection\Collection<int,PollSectionsEntity> $poll_sections
 */
class PollsEntity extends Entity
{
    public function getDate(): int
    {
        return (int) strtotime($this->visible_beg);
    }
    public function getUrl(): string
    {
        return (string) $this->poll;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function getEndText(): string
    {
        return $this->success_text;
    }
    public function getInfoText(): string
    {
        return $this->info_text ?? "";
    }
    public function getCreated(): int
    {
        return (int) strtotime($this->created);
    }
    public function getUpdated(): ?int
    {
        $temp = $this->updated ? strtotime($this->updated) : false;

        return $temp !== false ?
            $temp :
            null;
    }
    /** @return Collection<int,PollSectionsEntity> */
    public function getSections(): Collection
    {
        return $this->poll_sections;
    }
}
