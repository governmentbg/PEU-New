<?php

declare(strict_types=1);

namespace admin\modules\site\news;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class NewsTemplate implements TemplateInterface
{
    public function __construct(protected NewsService $service)
    {
    }
    public function getName(): string
    {
        return 'news';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => 'news.templates.subtitle', 'translate' => true ]
                )
            )
            ->addField(
                new Field(
                    'checkbox',
                    [ 'name'    => 'image' ],
                    [ 'label'   => 'news.templates.news.image' ]
                )
            )
            ->addField(
                new Field(
                    'number',
                    [ 'name'    => 'count' ],
                    [ 'label'   => 'news.templates.news.count' ]
                )
            )
            ->addField(
                new Field(
                    'multipleselect',
                    [ 'name'    => 'tags[]' ],
                    [ 'label'   => 'news.templates.news.tags', 'values' => $this->service->tags() ]
                )
            )
            ->setLayout([
                ['subtitle'],
                [ 'image:2', 'tags[]:10', 'count:4' ]
            ])
            ->populate($data);
    }
    public function getZones(): array
    {
        return [];
    }
    public function wildcard(): bool
    {
        return true;
    }
}
