<?php

declare(strict_types=1);

namespace admin\modules\site\galleries;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use vakata\intl\Intl;
use webadmin\modules\site\TemplateInterface;

class GalleriesTemplate implements TemplateInterface
{
    public function __construct(protected GalleriesService $service)
    {
    }
    public function getName(): string
    {
        return 'gallery';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'number',
                    [ 'name'    => 'count' ],
                    [ 'label'   => 'galleries.templates.gallery.count' ]
                )
            )
                ->addField(
                    new Field(
                        'multipleselect',
                        [ 'name'    => 'tags[]' ],
                        [ 'label'   => 'galleries.templates.gallery.tags', 'values' => $this->service->tags() ]
                    )
                )
                ->setLayout([
                    [ 'tags[]:12', 'count:4' ]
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
