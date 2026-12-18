<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

/**
 * @property int $calendar
 * @property int $lang
 * @property int $regulation
 * @property string $name
 * @property ?string $description
 * @property string $event_date
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property ?string $next_workday
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property ?string $long_name
 * @property \vakata\collection\Collection<int,CategoriesKeywordsEntity> $categories_keywords via docalendar_keywords
 * @property LanguagesEntity $languages
 * @property DocregulationsEntity $docregulations
 */
class DocalendarEntity extends Entity
{
    public function getName(): string
    {
        return (string) $this->name;
    }
    public function getLongName(): string
    {
        return (string) $this->long_name;
    }
    public function getUrl(): string
    {
        return (string) $this->calendar;
    }
    public function getEventDate(): int
    {
        return (int) strtotime($this->event_date);
    }
    public function getCreated(): int
    {
        return (int) strtotime($this->created);
    }
    public function getNextWorkDay(): int
    {
        return (int) strtotime($this->next_workday ?? "");
    }
    public function getUpdated(): ?int
    {
        $temp = $this->updated ? strtotime($this->updated) : false;

        return $temp !== false ?
            $temp :
            null;
    }
}
