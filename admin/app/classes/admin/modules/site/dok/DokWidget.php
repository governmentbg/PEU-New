<?php

declare(strict_types=1);

namespace admin\modules\site\dok;

use admin\modules\site\dok\DokService;
use vakata\intl\Intl;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class DokWidget implements WidgetInterface
{
    public const string NAME = 'dok';

    public function __construct(
        protected DokService $service, 
        protected Intl $intl
    ) {
    }
    public function getName(): string
    {
        return self::NAME;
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
                    [ 'label'   => $this->intl->get(self::NAME . '.widgets.' . self::NAME . '.title') ]
                )
            )
            ->addField(
                new Field(
                    'number',
                    [ 'name'    => 'limit' ],
                    [ 'label'   => $this->intl->get(self::NAME . '.widgets.' . self::NAME . '.limit') ]
                )
            )
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'link' ],
                    [ 'label'   => $this->intl->get(self::NAME . '.widgets.' . self::NAME . '.link') ]
                )
            )
             ->addField(
                 new Field(
                    'text',
                    [ 'name'    => 'link_text' ],
                    [ 'label'   => $this->intl->get(self::NAME . '.widgets.' . self::NAME . '.link_text') ]
                 )
             )
            ->populate($data)
            ->setLayout([
                [ 'title' ],
                [ 'limit' ],
                [ 'link', 'link_text' ]
            ]);
    }
}
