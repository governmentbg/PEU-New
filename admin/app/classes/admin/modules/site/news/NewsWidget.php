<?php

declare(strict_types=1);

namespace admin\modules\site\news;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use vakata\intl\Intl;
use webadmin\modules\site\WidgetInterface;

class NewsWidget implements WidgetInterface
{
    public function __construct(protected NewsService $service)
    {
    }
    public function getName(): string
    {
        return 'news';
    }
    /**
     * @param array<string,mixed> $data
     * @param array<string,mixed> $context
     * @return Form
     */
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'news.widgets.news.title' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'button' ],
                    [ 'label'   => 'news.widgets.news.button' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'link' ],
                    [ 'label'   => 'news.widgets.news.link' ]
                )
            )
            ->addField(
                new Field(
                    'select',
                    [ 'name'    => 'type' ],
                    [
                        'label'     => 'news.widgets.news.type',
                        'values'    => [
                            1 => 'Снимка, заглавие и дата',
                            2 => 'Заглавие и дата',
                            3 => 'Само заглавие'
                        ]
                    ]
                )
            )
            ->addField(
                new Field(
                    'number',
                    [ 'name'    => 'count' ],
                    [ 'label'   => 'news.widgets.news.count' ]
                )
            )
            ->addField(
                new Field(
                    'multipleselect',
                    [ 'name'    => 'tags[]' ],
                    [ 'label'   => 'news.widgets.news.tags', 'values' => $this->service->tags() ]
                )
            )
            ->populate($data)
            ->setLayout([
                [ 'title', 'type' ],
                [ 'tags[]', 'count' ],
                [ 'button', 'link' ]
            ]);
    }
}
