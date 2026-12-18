<?php

declare(strict_types=1);

namespace site\modules\news;

use RuntimeException;
use schema\NewsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class NewsService
{
    public function __construct(protected DBInterface $db)
    {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<NewsEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('news')
            ->filter('lang', $lang)
            ->where(
                'news.hidden = 0 AND news.visible_beg <= ? AND (news.visible_end IS NULL OR news.visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            );
    }

    public function single(int $lang, int $id, array $tags = []): ?NewsEntity
    {
        $repo = $this->repository($lang)
            ->filter('news', $id)
            ->with('news_files', true, 'pos')
            ->with('news_files.uploads')
            ->with('news_images', true, 'pos')
            ->with('news_images.uploads');

        if (count($tags)) {
            $repo->filter('tags.tag', $tags);
        }

        /** @var ?NewsEntity $item */
        $item = $repo->select()[0] ?? null;

        if ($item) {
            $temp = $this->repository($lang)
                ->where('fordate >= ?', [ $item->fordate ])
                ->sort('fordate')
                ->filter('news', $id, true)
                ->limit(1, 0, true);

            if (count($tags)) {
                $temp->filter('tags.tag', $tags);
            }
            $item->setPrev($temp->select([ 'title', 'fordate' ])[0] ?? null);
            $temp = $this->repository($lang)
                ->where('fordate <= ?', [ $item->fordate ])
                ->sort('fordate', true)
                ->filter('news', $id, true)
                ->limit(1, 0, true);

            if (count($tags)) {
                $temp->filter('tags.tag', $tags);
            }
            if ($item->getPrev()) {
                $temp->filter('news', $item->getPrev()->news, true);
            }
            $item->setNext($temp->select([ 'title', 'fordate' ])[0] ?? null);
        }

        return $item;
    }
    /**
     * @return array{count:int,items:Collection<int,NewsEntity>}
     */
    public function listing(
        int $lang,
        array $params = [],
        array $tags = [],
        bool $image = true,
        int $page = 1,
        int $perpage = 10
    ): array {
        $repo = $this->repository($lang)
            ->limit($perpage, (max(1, $page) - 1) * $perpage, true)
            ->sort('fordate', true);

        if (count($tags)) {
            $repo->filter('tags.tag', $tags);
        }
        if (isset($params['start'])) {
            $repo->where('fordate >= ?', [ $params['start'] ]);
        }
        if (isset($params['end'])) {
            $repo->where('fordate <= ?', [ $params['end'] ]);
        }
        if (isset($params['term'])) {
            $repo->where(
                'news.tsindex @@ websearch_to_tsquery(?, ?)',
                [ ($lang === 1 ? 'bulgarian' : 'english'), $params['term'] ]
            );
        }

        if ($image) {
            $repo->with('news_images', true, 'pos')
            ->with('news_images.uploads');
        }

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'title', 'fordate' ])
        ];
    }
    /**
     * @return Collection<int,NewsEntity>
     */
    public function top(int $type, int $lang, array $tags = [], int $limit = 4): Collection
    {
        $repo = $this->repository($lang)
            ->limit($limit, 0, true)
            ->sort('fordate', true);

        if (count($tags)) {
            $repo->filter('tags.tag', $tags);
        }

        switch ($type) {
            case 1:
                $repo->with('news_images', true, 'pos')
                    ->with('news_images.uploads');
                $columns = [ 'title', 'fordate' ];
                break;
            case 2:
                $columns = [ 'title', 'fordate' ];
                break;
            case 3:
                $columns = [ 'title' ];
                break;
            default:
                throw new RuntimeException();
        }

        return $repo->collection($columns);
    }
}
