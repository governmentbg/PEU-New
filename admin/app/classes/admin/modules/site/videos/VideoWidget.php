<?php

declare(strict_types=1);

namespace admin\modules\site\videos;

use vakata\validation\Validator;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class VideoWidget implements WidgetInterface
{
    public function getName(): string
    {
        return 'video';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        $form = (new Form())
            ->addField(
                new Field(
                    'text',
                    [ 'name'    => 'title' ],
                    [ 'label'   => 'videos.widgets.video.title' ]
                )
            )
            ->addField(
                new Field(
                    'file',
                    [ 'name'    => 'file' ],
                    [ 'label'   => 'videos.widgets.video.file' ]
                )
            )
            ->addField(
                new Field(
                    'url',
                    [ 'name'    => 'url' ],
                    [ 'label'   => 'videos.widgets.video.url' ]
                )
            )
            ->addField(
                new Field(
                    'textarea',
                    [ 'name'    => 'description' ],
                    [ 'label'   => 'videos.widgets.video.description' ]
                )
            )
            ->setLayout([
                [ 'title' ],
                [ 'file' ],
                [ 'url' ],
                [ 'description' ]
            ])
            ->populate($data);

        $validator = (new Validator())
            ->optional('url')
            ->regex(
                '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                'Невалиден адрес на видео'
            );

        return $form->setValidator($validator);
    }
}
