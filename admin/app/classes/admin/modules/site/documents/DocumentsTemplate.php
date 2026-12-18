<?php

declare(strict_types=1);

namespace admin\modules\site\documents;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class DocumentsTemplate implements TemplateInterface
{
    public function __construct(protected DocumentsService $service)
    {
    }
    public function getName(): string
    {
        return 'documents';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'perpage'], ['label' => 'documents.templates.documents.perpage'])
            )
            ->addField(
                new Field(
                    'multipleselect',
                    [ 'name'    => 'tags[]' ],
                    [ 'label'   => 'documents.templates.documents.tags', 'values' => $this->service->tags() ]
                )
            )
            ->populate($data);
    }
    public function getZones(): array
    {
        return ["main", "sidebar"];
    }
    public function wildcard(): bool
    {
        return true;
    }
}
