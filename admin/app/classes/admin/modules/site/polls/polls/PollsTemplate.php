<?php

declare(strict_types=1);

namespace admin\modules\site\polls\polls;

use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\TemplateInterface;

class PollsTemplate implements TemplateInterface
{
    public function getName(): string
    {
        return 'polls';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'number',
                    [ 'name'    => 'perpage' ],
                    [ 'label'   => 'polls.templates.polls.perpage' ]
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
