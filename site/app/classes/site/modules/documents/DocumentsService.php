<?php

declare(strict_types=1);

namespace site\modules\documents;

use schema\DocumentsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class DocumentsService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @psalm-suppress all
     * @return TableQueryMapped<DocumentsEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('documents')
            ->filter('lang', $lang)
            ->where(
                'documents.hidden = 0 AND
                documents.visible_beg <= ? AND
                (
                    documents.visible_end IS NULL OR
                    documents.visible_end >= ?
                )',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }
    /**
     * @return array{count:int,items:Collection<int,DocumentsEntity>}
     */
    public function listing(int $lang, array $params, array $tags = [], int $page = 1, int $perpage = 10): array
    {
        $repo = $this->repository($lang)
            ->paginate(max(1, $page), $perpage)
            ->order('datefor DESC, document DESC')
            ->with('document_files', true, 'pos')
            ->with('document_files.uploads');

        if (count($tags)) {
            $repo->filter('tags.tag', $tags);
        }
        if (isset($params['start'])) {
            $repo->where('datefor >= ?', [ $params['start'] ]);
        }
        if (isset($params['end'])) {
            $repo->where('datefor <= ?', [ $params['end'] ]);
        }
        if (isset($params['term'])) {
            $repo->where(
                'documents.tsindex @@ websearch_to_tsquery(?, ?)',
                [ ($lang === 1 ? 'bulgarian' : 'english'), $params['term'] ]
            );
        }

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'title', 'datefor' ])
        ];
    }
    public function single(int $lang, int $id): ?DocumentsEntity
    {
        $repo = $this->repository($lang)
            ->filter('document', $id)
            ->with('document_files', true, 'pos')
            ->with('document_files.uploads');

        /** @var ?DocumentsEntity $item */
        return $repo->select()[0] ?? null;
    }
}
