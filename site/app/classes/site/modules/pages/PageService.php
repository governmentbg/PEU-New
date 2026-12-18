<?php

declare(strict_types=1);

namespace site\modules\pages;

use vakata\database\DBInterface;

class PageService
{
    public function __construct(protected DBInterface $db)
    {
    }

    public function getKeywords(array $ids): array
    {
        return $this->db->tableMapped('categories_keywords')
            ->filter('keyword', $ids)
            ->collection()
            ->toArray();
    }
    public function getDocuments(int $lang, ?array $ids, ?array $tags): array
    {
        $repo = $this->db->tableMapped('documents')
            ->filter('lang', $lang)
            ->where(
                'documents.hidden = 0 AND documents.visible_beg <= ? 
                AND (documents.visible_end IS NULL OR documents.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );

        if($ids) {
            $repo->filter('document', $ids);
        }

        if($tags) {
            $repo->filter('tags.tag', $tags);
        }

        return $repo->collection()->toArray();
    }
}
