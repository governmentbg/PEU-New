<?php

declare(strict_types=1);

namespace admin\modules\site\news;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use vakata\intl\Intl;
use webadmin\modules\site\WidgetInterface;

class NewsLinksWidget implements WidgetInterface
{
    public function __construct(
        protected NewsService $service,
        protected Intl $intl
    ) {
    }
    public function getName(): string
    {
        return 'news_links';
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
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'links' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.links-icons.links',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'icon' ],
                                    [ 'label'   => 'pages.widgets.links-icons.links.icon' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.links-icons.links.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'link' ],
                                    [ 'label'   => 'pages.widgets.links-icons.links.link' ]
                                )
                            )
                    ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'link' ],
                    [ 'label'   => 'news.widgets.news.link' ]
                )
            )
            ->populate($data)
            ->setLayout([
                [ 'title', 'link' ],
                [ 'tags[]', 'count' ],
                [ 'links' ]
            ]);
    }
}
