<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use vakata\database\DBInterface;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class PageTemplate implements TemplateInterface
{
    protected DBInterface $db;

    public function __construct(DBInterface $db)
    {
        $this->db = $db;
    }

    public function getName(): string
    {
        return 'page';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        $keywords = $this->db->rows(
            "SELECT keyword, (k.title || ' (' || c.title || ')') as name 
            FROM categories_keywords k
            JOIN categories c ON k.category = c.category
            ORDER BY c.title ASC, k.title ASC
        ")->toArray('keyword', 'name');

        return (new Form())
            ->addField(
                new Field(
                    'select',
                    [ 'name' => 'menu' ],
                    [
                        'label'     => 'pages.template.page.menu',
                        'values'    => [ 0 => 'Без меню', 1 => 'Съседни страници', 2 => 'Подстраници' ]
                    ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => 'pages.template.page.subtitle' ]
                )
            )
            ->addField(
                new Field(
                    'richtext',
                    [ 'name' => 'content' ],
                    [ 'label' => '' ]
                )
            )
            ->addField(
                new Field(
                    'multipleselect',
                    [ 'name'    => 'keywords[]' ],
                    [ 'label'   => 'pages.templates.page.keywords', 'values' => $keywords ]
                )
            )
            ->setLayout([
                [ 'menu' ],
                [ 'subtitle' ],
                [ 'content' ],
                [ 'keywords[]' ],
            ])
            ->populate($data);
    }
    public function getZones(): array
    {
        return [];
    }
    public function wildcard(): bool
    {
        return false;
    }
}
