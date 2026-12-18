<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $service
 * @property int $lang
 * @property string $title
 * @property ?string $services
 * @property int $hidden
 * @property string $created
 * @property ?string $updated
 * @property \vakata\collection\Collection<int,CategoriesKeywordsEntity> $categories_keywords via nraservices_keywords
 * @property LanguagesEntity $lang_languages
 */
class NraservicesEntity extends Entity
{
    public function getTitle(): string
    {
        return (string) $this->title;
    }
    public function getUrl(): string
    {
        return (string) $this->contact;
    }
    public function getServices(): array
    {
        return json_decode($this->services ?? "{}", true) ?? [];
    }
    public function getServiceFirstFour(): array
    {
        return array_slice($this->getServices(), 0, 4);
    }
    public function getServiceRest(): array
    {
        return array_slice($this->getServices(), 4);
    }
}
