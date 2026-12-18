<?php

declare(strict_types=1);

namespace admin\modules\system\file_link_picker;

use vakata\http\Response as Response;
use vakata\views\View;
use vakata\views\Views;

class FileLinkPickerController
{
    public function __construct(
        protected Views $views,
        protected FileLinkPickerService $service,
    ) {
        $views->addFolder('file_link_picker', __DIR__ . '/views');
    }

    public function getIndex(): Response
    {
        return new Response(
            200,
            $this->views->render(
                'file_link_picker::index',
                [
                    'name'      => "pages",
                    'languages' => $this->service->availableLanguages(),
                ]
            )
        );
    }
}
