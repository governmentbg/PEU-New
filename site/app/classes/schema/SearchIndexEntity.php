<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property string $si
 * @property string $url
 * @property string $title
 * @property string $data
 * @property string $meta
 * @property string $indexed
 * @property int $remove
 * @property ?int $site
 * @property ?int $lang
 * @property ?LanguagesEntity $languages
 * @property ?SitesEntity $sites
 */
class SearchIndexEntity extends Entity
{
    protected array $meta_data;

    public function __construct(array $data = [], array $lazy = [], array $relations = [])
    {
        parent::__construct($data, $lazy, $relations);

        $this->meta_data = isset($data['meta']) && is_string($data['meta']) ?
            json_decode($data['meta'], true) :
            [];
    }
    public function getUrl(): string
    {
        return $this->url;
    }
    public function getTitle(): string
    {
        return $this->meta_data['title'] ?? $this->title;
    }
}
