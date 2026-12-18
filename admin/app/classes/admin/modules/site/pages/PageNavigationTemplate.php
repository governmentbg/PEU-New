<?php

declare(strict_types=1);

namespace admin\modules\site\pages;

use vakata\database\DBInterface;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class PageNavigationTemplate implements TemplateInterface
{
    protected DBInterface $db;

    public function __construct(DBInterface $db)
    {
        $this->db = $db;
    }
    public function getName(): string
    {
        return 'page_navigation';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        $keywords = $this->db->rows(
            "SELECT keyword, (k.title || ' (' || c.title || ')') as name 
            FROM categories_keywords k
            JOIN categories c ON k.category = c.category
            ORDER BY c.title ASC, k.title ASC
        ")->toArray('keyword', 'name');
        $documents = $this->db->rows("SELECT document, title FROM documents")->toArray('document', 'title');

    
        $tags = $this->db->rows("SELECT tag, name FROM tags")->toArray('tag', 'name');

        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => 'pages.template.page_navigation.subtitle' ]
                )
            )
            ->addField(
                new Field(
                    'richtext',
                    [ 'name'    => 'before_sections' ],
                    [ 'label'   => 'pages.template.page_navigation.before_sections' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'video_link' ],
                    [ 'label'   => 'pages.template.page_navigation.video_link' ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'video_text' ],
                    [ 'label'   => 'pages.template.page_navigation.video_text' ]
                )
            )
            ->addField(
                new Field(
                    'json',
                    [ 'name'    => 'contents' ],
                    [
                        'submitHidden'  => true,
                        'label' => 'pages.widgets.page_navigation.contents',
                        'form'  => (new Form())
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'title' ],
                                    [ 'label'   => 'pages.widgets.page_navigation.title' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'richtext',
                                    [ 'name'    => 'description' ],
                                    [ 'label'   => 'pages.widgets.page_navigation.description' ]
                                )
                            )
                            ->addField(
                                new Field(
                                    'text',
                                    [ 'name'    => 'video_link' ],
                                    [ 'label'   => 'pages.template.page_navigation.video_link' ]
                                )
                            )
                            ->setLayout([
                                [ 'title' ],
                                [ 'description' ],
                                [ 'video_link' ],
                            ])
                    ]
                )
            )
            ->addField(
                new Field(
                    'multipleselect',
                    [ 'name'    => 'keywords[]' ],
                    [ 'label'   => 'pages.templates.page_navigation.keywords', 'values' => $keywords ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'document_title' ],
                    [ 'label'   => 'pages.template.page_navigation.document_title' ]
                )
            )
            ->addField(
                new Field(
                    'multipleselect',
                    [ 'name'    => 'documents[]' ],
                    [ 'label'   => 'pages.templates.page_navigation.documents', 'values' => $documents ]
                )
            ) 
            ->addField(
                new Field(
                    'multipleselect',
                    [ 'name'    => 'tags[]' ],
                    [ 'label'   => 'pages.templates.page_navigation.tags', 'values' => $tags ]
                )
            )
            ->setLayout([
                [ 'subtitle' ],
                [ 'before_sections' ],
                'Видео секция',
                [ 'video_text', 'video_link' ],
                [ 'contents' ],
                [ 'keywords[]' ],
                'Документи',
                [ 'document_title' ],
                [ 'documents[]', 'tags[]' ]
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
