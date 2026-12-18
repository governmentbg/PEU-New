<?php

declare(strict_types=1);

namespace site\modules\pages;

use schema\CategoriesKeywordsEntity;
use schema\SearchIndexEntity;
use vakata\database\DBInterface;
use vakata\collection\Collection;
use vakata\database\schema\TableQueryMapped;

class SearchService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @return array{count:int,items:Collection<int,SearchIndexEntity>}
     */
    public function listing(int $lang, string $q, int $page = 1, int $perpage = 10): array
    {
        $dictionaries = [
            1 => 'bulgarian',
            2 => 'english'
        ];
        /** @var TableQueryMapped<SearchIndexEntity> $results */
        $results = $this->db->tableMapped('search_index')
            ->where(
                'tsindex @@ websearch_to_tsquery(?, ?) AND lang = ?',
                [
                    $dictionaries[$lang] ?? 'simple',
                    $q,
                    $lang
                ]
            )
            ->paginate($page, $perpage);

        return [
            'count' => $results->count(),
            'items' => $results->collection([ 'url', 'title', 'meta' ])
        ];
    }

    public function localSearch(int $lang, array $params): array
    {
        $dictionaries = [
            1 => 'bulgarian',
            2 => 'english'
        ];

        $filter = [
            "lang"    => $lang,
            "keyword" => $params['keyword'],
            "hidden"  => 0
        ];
        if (isset($params['term'])) {
            $filter['dict'] = $dictionaries[$lang] ?? 'simple';
            $filter['term'] = $params['term'];
        }

        if (isset($params['start']) && !empty($params['start'])) {
            $filter['start'] = date('Y-m-d', strtotime($params['start'] ?? 0) ?: 0);
        }
        if (isset($params['end']) && !empty($params['end'])) {
            $filter['end'] = date('Y-m-d', strtotime($params['end'] ?? 0) ?: 0);
        }
        $sql = "
            SELECT
                d.calendar as id
                , d.name
                , 'calendar' as type
                , d.event_date as date
                , '' as url
            FROM docalendar d
            JOIN docalendar_keywords k ON d.calendar = k.calendar
            WHERE 
                d.lang = :lang 
                and k.keyword = :keyword
                AND d.hidden = :hidden
                " . (
                    isset($params['term']) && !empty($params['term'])
                    ? " AND d.tsindex @@ websearch_to_tsquery(:dict, :term)"
                    : ""
                ) . "
                " . (
                    isset($params['start']) && !empty($params['start'])
                    ? " AND d.event_date >= :start"
                    : ""
                ) . "
                " . (
                    isset($params['end'])  && !empty($params['end'])
                    ? " AND d.event_date <= :end"
                    : ""
                ) . "
            UNION 
            SELECT
                c.contact as id
                , c.title as name
                , 'contacts' as type
                , null as date
                , '' as url
            FROM contacts c
            JOIN contacts_keywords k ON c.contact = k.contact
            WHERE 
                c.lang = :lang 
                AND k.keyword = :keyword
                " . (
                    isset($params['term']) && !empty($params['term'])
                    ? " AND c.tsindex @@ websearch_to_tsquery(:dict, :term)"
                    : ""
                ) . "
            UNION 
            SELECT
                s.service as id
                , s.title as name
                , 'nraservice' as type
                , null as date
                , '' as url
            FROM nraservices s
            JOIN nraservices_keywords k ON s.service = k.service
            WHERE 
                s.lang = :lang 
                AND k.keyword = :keyword
                AND s.hidden = :hidden
                " . (
                    isset($params['term']) && !empty($params['term'])
                    ? " AND s.tsindex @@ websearch_to_tsquery(:dict, :term)"
                    : ""
                ) . "
            UNION
            SELECT 
                id
                , title as name
                , 'page' as type
                , created as date
                , url
            FROM tree_data_pub
            WHERE lang = :lang
            AND jsonb_path_match(
                content::jsonb, 
                '$.*.keywords == \$kw', 
                jsonb_build_object('kw', :keyword::int)
            )
            " . (
                isset($params['term']) && !empty($params['term'])
                ? " AND tsindex @@ websearch_to_tsquery(:dict, :term)"
                : ""
            ) . "
        ";

        return $this->db->query($sql, $filter)->toArray();
    }

    public function getKeyword(int $keyword): ?CategoriesKeywordsEntity
    {
        return $this->db->tableMapped('categories_keywords')
            ->filter('keyword', $keyword)
            ->filter('hidden', 0)
            ->select()[0] ?? null;
    }
}
