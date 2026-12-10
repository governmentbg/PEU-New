<?php

declare(strict_types=1);

namespace site\modules\pages;

use Psr\SimpleCache\CacheInterface;
use site\exceptions\ValidationException;
use vakata\config\Config;
use vakata\jwt\JWT;
use vakata\mail\driver\SenderInterface;
use vakata\mail\Mail;
use vakata\validation\Validator;

class ContactsService
{
    public function __construct(
        protected SenderInterface $sender,
        protected CacheInterface $cache,
        protected Config $config
    )
    {
    }
    protected function hashCode(string $code): string
    {
        return sha1('saltzzzz' . $code . '&*%1');
    }
    public function hash(string $code): string
    {
        $hash = $this->hashCode($code);

        return (new JWT())
            ->setClaim('hash', $hash)
            ->setExpiration(time() + 15 * 60)
            ->sign($this->config->getString('SIGNATUREKEY'))
            ->toString();
    }
    public function send(array $data, array $mails): void
    {
        if (!count($mails)) {
            throw new ValidationException('contacts.notallowed');
        }
        try {
            if (
                !isset($data['hash']) ||
                !strlen(trim($data['hash'])) ||
                !isset($data['captcha']) ||
                !strlen(trim($data['captcha']))
            ) {
                throw new ValidationException();
            }
            $hash = JWT::fromString($data['hash']);

            if (
                !$hash->isValid() ||
                !$hash->verify($this->config->getString('SIGNATUREKEY')) ||
                $hash->getClaim('hash') !== $this->hashCode($data['captcha'])
            ) {
                throw new ValidationException();
            }
            if ($this->cache->get('contacts_' . $hash->getClaim('hash'))) {
                throw new ValidationException();
            }
            $this->cache->set('contacts_' . $hash->getClaim('hash'), 1, time() + 15 * 60);

        } catch (\Throwable $e) {
            throw new ValidationException('forms.captcha.invalid');
        }

        $errors = $this->validate($data, $mails);

        if (count($errors)) {
            throw (new ValidationException())
                ->setErrors(
                    array_map(
                        function (array $item): string {
                            return $item['message'];
                        },
                        $errors
                    )
                );
        }

        $content = '<ul>';

        if (isset($data['name']) && strlen(trim($data['name']))) {
            $content .= '<li>Име: ' . htmlspecialchars($data['name']) . '</li>';
        }
        $content .= '<li>Е-мейл: ' . htmlspecialchars($data['mail']) . '</li>';
        $content .= '<li>Телефон: ' . htmlspecialchars($data['phone']) . '</li>';
        $content .= '</ul>';
        $content .= '<p><strong>Съобщение</strong></p>';
        $content .= '<p>' . htmlspecialchars($data['content']) . '</p>';

        $mail = (new Mail($data['mail'], '', $content))
            ->setTo($data['recipient']);

        $this->sender->send($mail);
    }
    protected function validate(array $data, array $mails): array
    {
        return (new Validator())
            ->optional('name')
                ->maxLength(255, 'contacts.name.toolong')
            ->required('mail', 'contacts.mail.missing')
                ->maxLength(255, 'contacts.mail.toolong')
                ->mail('contacts.mail.invalid')
            ->required('phone', 'contacts.phone.missing')
                ->maxLength(10, 'contacts.phone.toolong')
            ->required('content', 'contacts.content.missing')
                ->maxLength(1500, 'contacts.content.toolong')
            ->required('recipient', 'contacts.recipient.missing')
                ->callback(
                    function (mixed $value) use ($mails): bool {
                        if (!is_string($value)) {
                            return false;
                        }

                        foreach ($mails as $mail) {
                            if ($mail['mail'] === $value) {
                                return true;
                            }
                        }

                        return false;
                    }
                )
            ->run($data);
    }
}
