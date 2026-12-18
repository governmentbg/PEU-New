<?php

declare(strict_types=1);

namespace site\modules\contacts;

use schema\ContactsEntity;
use schema\TownsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class ContactsService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<ContactsEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('contacts')
            ->with('towns')
            ->filter('lang', $lang)
            ->filter('hidden', 0);
    }

    public function single(int $lang, int $id): ?ContactsEntity
    {
        return $this->repository($lang)
            ->filter('town', $id)
            ->select()[0] ?? null;
    }

    /**
     * @return Collection<int,ContactsEntity>
     */
    public function getContacts(int $lang, int $id): Collection
    {
        return $this->repository($lang)
            ->filter('town', $id)
            ->collection();
    }

    /**
     * @return Collection<int,ContactsEntity>
     */
    public function listing(
        int $lang
    ): Collection {
        return $this->repository($lang)
            ->sort('title', false)
            ->collection();
    }

    public function getTowns(int $lang): array
    {
        return $this->db->all('
            SELECT towns.town, towns.name, towns.coordinates 
            FROM towns
            JOIN contacts 
                ON contacts.town = towns.town
            WHERE 
                towns.lang = ?
                AND towns.hidden = ?
                AND contacts.lang = ?
                AND contacts.hidden = ?
            GROUP BY towns.town
            ORDER BY towns.name ASC
        ', [$lang, 0, $lang, 0]);
    }
}
