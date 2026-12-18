<?php

declare(strict_types=1);

namespace admin\modules\system\file_link_picker;

use vakata\database\DBInterface;
use vakata\di\DIContainer;
use vakata\user\User;

class FileLinkPickerService
{
    public function __construct(
        protected DIContainer $container,
        protected DBInterface $db,
        protected User $user
    ) {
        $this->db = $db;
    }
    public function availableLanguages(): array
    {
        return $this->db->rows(
            "SELECT lang, code FROM languages WHERE lang IN (??)",
            [array_merge(['' => 0], array_keys($this->user->languages))]
        )->toArray('lang', 'code');
    }
}
