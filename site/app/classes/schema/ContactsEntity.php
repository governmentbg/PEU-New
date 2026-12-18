<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $contact
 * @property int $lang
 * @property int $town
 * @property string $title
 * @property string $coordinates
 * @property ?string $address
 * @property ?string $phones
 * @property ?string $emails
 * @property ?string $worktime
 * @property ?string $links
 * @property ?int $site
 * @property int $hidden
 * @property ?string $description
 * @property \vakata\collection\Collection<int,CategoriesKeywordsEntity> $categories_keywords via contacts_keywords
 * @property LanguagesEntity $lang_languages
 * @property ?SitesEntity $sites
 * @property TownsEntity $towns
 */
class ContactsEntity extends Entity
{
    public function getTitle(): string
    {
        return (string) $this->title;
    }
    public function getDescription(): string
    {
        return (string) $this->description;
    }
    public function getUrl(): string
    {
        return (string) $this->contact;
    }
    public function getTown(): string
    {
        return $this->towns->name;
    }
    public function getCoordinates(): array
    {
        return json_decode($this->coordinates, true) ?? $this->towns->getCoordinates();
    }
    public function getAddress(): array
    {
        return $this->address ?
            array_map(
                function (array $item): string {
                    return (string) $item['name'];
                },
                json_decode($this->address, true)
            ) :
            [];
    }
    public function getPhones(): array
    {
        $data = json_decode($this->phones ?? "{}", true) ?? [];

        return count($data) ? array_column($data, 'name') : [];
    }
    public function getEmails(): array
    {
        $data = json_decode($this->emails ?? "{}", true) ?? [];

        return count($data) ? array_column($data, 'name') : [];
    }
    public function getWorktime(): array
    {
        $data = json_decode($this->worktime ?? "{}", true) ?? [];

        return count($data) ? array_column($data, 'name') : [];
    }

    public function getLinks(): array
    {
        return $this->links ? json_decode($this->links ?? "{}", true) : [];
    }
}
