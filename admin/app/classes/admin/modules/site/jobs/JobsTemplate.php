<?php

declare(strict_types=1);

namespace admin\modules\site\jobs;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class JobsTemplate implements TemplateInterface
{
    public const string NAME = 'jobs';

    public function __construct(protected JobsService $service)
    {
    }
    public function getName(): string
    {
        return JobsTemplate::NAME;
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'subtitle' ],
                    [ 'label'   => JobsTemplate::NAME.'.templates.subtitle', 'translate' => true ]
                )
            )
            ->addField(
                new Field(
                    'select',
                    [ 'name'    => 'status' ],
                    [ 
                        'label'   => JobsTemplate::NAME.'.templates.status', 
                        'values' => $this->service->getStatusesTemplate()
                    ]
                )
            )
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
