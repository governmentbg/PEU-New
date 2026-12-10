<?php

namespace admin\components;

use vakata\database\DBInterface;

class Journal
{
    public function __construct(
        protected DBInterface $db,
        protected string $ip,
        protected string $ua
    )
    {
    }
    public function log(string $message, array $context = []): void
    {
        $this->db->table('log_system')
            ->insert(
                array_merge(
                    $context,
                    [
                        'message'   => $message,
                        'lvl'       => 'info',
                        'context'   => json_encode(
                            $context,
                            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
                        ),
                        'created'   => date('Y-m-d H:i:s'),
                        'ua'        => $this->ua,
                        'ip'        => $this->ip
                    ]
                )
            );
    }
}
