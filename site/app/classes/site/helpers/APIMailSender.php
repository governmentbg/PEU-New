<?php

declare(strict_types=1);

namespace site\helpers;

use vakata\jwt\JWT;
use vakata\mail\driver\SenderInterface;
use vakata\mail\MailException;
use vakata\mail\MailInterface;

class APIMailSender implements SenderInterface
{
    protected string $token;
    public function __construct(protected string $url, string $host, string $sKey, string $eKey)
    {
        $this->token = (new JWT())
            ->setClaim('host', $host)
            ->sign($sKey)
            ->toString($eKey);
    }
    public function send(MailInterface $message): void
    {
        try {
            file_get_contents(
                $this->url,
                false,
                stream_context_create([
                    'ssl' => [
                        'verify_peer'       => false,
                        'verify_peer_name'  => false
                    ],
                    'http' => [
                        'method' => 'POST',
                        'header' => [
                            'Content-Type: application/json',
                            'Authorization: Token ' . $this->token
                        ],
                        'content' => json_encode([
                            'mail'  => base64_encode((string) $message)
                        ])
                    ]
                ])
            );
        } catch (\Throwable $e) {
            throw new MailException();
        }
    }
}
