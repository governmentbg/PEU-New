<?php

declare(strict_types=1);

namespace site\helpers;

use vakata\collection\Collection;

class MyCollection
{
    public static function keywords(array $item): array
    {
        return Collection::from($item)
                ->map(function (mixed $document) {
                    $keywords = $document->categories_keywords ?? [];

                    return Collection::from($keywords)
                        ->map(function (mixed $v) {
                            return [
                                'keyword'   => $v->keyword,
                                'title'     => $v->title
                            ];
                        })->toArray();
                })
                ->flatten()
                ->unique()
                ->toArray();
    }
}
