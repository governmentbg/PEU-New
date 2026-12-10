<?php

declare(strict_types=1);

namespace site\modules\subscriptions;

use site\components\Page;
use site\components\Site;
use site\exceptions\ValidationException;
use vakata\cache\CacheInterface;
use vakata\collection\Collection;
use vakata\config\Config;
use vakata\database\DBInterface;
use vakata\http\Uri;
use vakata\jwt\JWT;
use vakata\mail\driver\SenderInterface;
use vakata\mail\Mail;
use vakata\validation\Validator;
use schema\SubscriptionsEntity;
use vakata\views\Views;

class SubscriptionsService
{
    public function __construct(
        protected DBInterface $db,
        protected Config $config,
        protected CacheInterface $cache,
        protected SenderInterface $sender,
        protected Uri $url,
        protected Views $views
    )
    {
        $this->views->addFolder('subscriptions', __DIR__ . '/views/mails');
    }
    public function confirm(JWT $token): void
    {
        try {
            $this->db->begin();

            $this->db->table('subscriptions')
                ->filter('subscriber', $token->getClaim('subscriber'))
                ->filter('subscription', $token->getClaim('subscription'))
                ->update([ 'confirmed' => date('Y-m-d H:i:s') ]);

            $mail = $this->db->one(
                'SELECT mail FROM subscribers WHERE subscriber = ?',
                [ $token->getClaim('subscriber') ]
            );

            if (!$mail) {
                throw new ValidationException();
            }

            $domain = $this->url->getHost();
            $new = (new JWT())
                ->setClaim('subscriber', $token->getClaim('subscriber'))
                ->setClaim('host', $this->url->getHost())
                ->setClaim('type', 'subscriptions')
                ->sign($this->config->getString('SIGNATUREKEY'))
                ->toString($this->config->getString('ENCRYPTIONKEY'));

            $mail = (new Mail(
                $this->config->getString('MAIL_FROM'),
                'Успешно регистриран абонамент за сайт ' . $domain,
                $this->views->render(
                    'subscriptions::confirm',
                    [
                        'domain'            => $domain,
                        'subscriptionUrl'   => $this->config->getString('SUBSCRIPTIONS_URL'),
                        'token'             => $new
                    ]
                )
            ))
                ->setTo($mail);

            $this->sender->send($mail);

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollback();

            throw $e;
        }
    }
    public function validateConfirmationToken(string $data): JWT
    {
        $token = JWT::fromString($data, $this->config->getString('ENCRYPTIONKEY'));

        if (
            !$token->isValid() ||
            !$token->verify($this->config->getString('SIGNATUREKEY')) ||
            !$token->getClaim('subscriber') ||
            !$token->getClaim('subscription') ||
            $token->getClaim('type') !== 'confirm' ||
            $token->getClaim('host') !== $this->url->getHost()
        ) {
            throw new ValidationException();
        }

        return $token;
    }
    public function validateSubscriptionsToken(string $data): JWT
    {
        $token = JWT::fromString($data, $this->config->getString('ENCRYPTIONKEY'));

        if (
            !$token->isValid() ||
            !$token->verify($this->config->getString('SIGNATUREKEY')) ||
            !$token->getClaim('subscriber') ||
            $token->getClaim('type') !== 'subscriptions' ||
            $token->getClaim('host') !== $this->url->getHost()
        ) {
            throw new ValidationException();
        }

        return $token;
    }
    public function validateSubscription(JWT $token): void
    {
        if (
            $this->db->one(
                'SELECT
                    1
                FROM
                    subscriptions
                WHERE
                    subscriber = ? AND
                    subscription = ? AND
                    confirmed IS NOT NULL',
                [ $token->getClaim('subscriber'), $token->getClaim('subscription') ]
            )
        ) {
            throw new ValidationException();
        }
    }
    public function getSubscriptions(int $subscriber, Site $site): Collection
    {
        /** @var Collection<int,SubscriptionsEntity> */
        $data = $this->db->tableMapped('subscriptions')
            ->filter('subscriber', $subscriber)
            ->where('confirmed IS NOT NULL')
            // ->where('unsubscribed IS NULL')
            ->collection();

        foreach ($data as $key => $item) {
            $page = $site->getPage($item->page, $item->lang);

            if (!$page) {
                $data->remove($key);
            } else {
                $item->setPage($page);
            }
        }

        return $data;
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
    public function checkCaptcha(array $data, string $key): void
    {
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
            if ($this->cache->get($key . '_' . $hash->getClaim('hash'))) {
                throw new ValidationException();
            }
            $this->cache->set(
                $key . '_' . $hash->getClaim('hash'),
                1,
                time() + 15 * 60
            );

        } catch (\Throwable $e) {
            throw new ValidationException('forms.captcha.invalid');
        }
    }
    public function subscribe(array $data, Page $page): void
    {
        $this->checkCaptcha($data, $page->template()->id() . '_' . $page->id());
        $validator = (new Validator())
            ->required('mail', 'subscription.errors.mail.missing')
                ->mail('subscription.errors.mail.invalid');

        $errors = $validator->run($data);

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

        try {
            $this->db->begin();

            if (
                !(
                    $subscriber = $this->db->one(
                        'SELECT subscriber FROM subscribers WHERE mail = ?',
                        [ strtolower($data['mail']) ]
                    )
                )
            ) {
                $subscriber = $this->db->table('subscribers')
                    ->insert([ 'mail' => $data['mail'] ])['subscriber'];
            } elseif (
                $this->db->one(
                    'SELECT 1 FROM subscriptions WHERE subscriber = ? AND page = ? AND lang = ?',
                    [ $subscriber, $page->id(), $page->language()->lang() ]
                )
            ) {
                throw new ValidationException('subscription.errors.alreadysubscribed');
            }

            $subscription = $this->db->table('subscriptions')
                ->insert([
                    'subscriber'    => $subscriber,
                    'page'          => $page->id(),
                    'lang'          => $page->language()->lang(),
                    'created'       => date('Y-m-d H:i:s'),
                    'confirmed'     => null,
                    'unsubscribed'  => null
                ])['subscription'];

            $token = (new JWT())
                ->setClaim('subscriber', $subscriber)
                ->setClaim('subscription', $subscription)
                ->setClaim('type', 'confirm')
                ->setClaim('host', $this->url->getHost())
                ->setExpiration(time() + 60 * 60 * 24)
                ->sign($this->config->getString('SIGNATUREKEY'))
                ->toString($this->config->getString('ENCRYPTIONKEY'));

            $domain = $this->url->getHost();
            $mail = (new Mail(
                $this->config->getString('MAIL_FROM'),
                'Потвърждаване на абонамент за сайта на ' . $domain,
                $this->views->render(
                    'subscriptions::subscribe',
                    [
                        'domain'        => $domain,
                        'pageTitle'     => $page->title(),
                        'pageUrl'       => $page->url(),
                        'confirmUrl'    => $this->config->getString('SUBSCRIPTIONS_CONFIRM_URL'),
                        'token'         => $token
                    ]
                )
            ))
                ->setTo($data['mail']);

            $this->sender->send($mail);

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollback();

            throw $e;
        }
    }
    public function saveSubscriptions(int $subscriber, array $data): void
    {
        $this->checkCaptcha($data, 'subscriptions');

        try {
            $this->db->begin();

            $all = $this->db->all(
                'SELECT subscription, unsubscribed FROM subscriptions WHERE subscriber = ?',
                [ $subscriber ]
            );
            $data['subscription'] = $data['subscription'] ?? [];
            $sub = [];
            $unsub = [];

            foreach ($all as $item) {
                if (isset($data['subscription'][$item['subscription']])) {
                    $sub[] = $item['subscription'];
                } elseif (!$item['unsubscribed']) {
                    $unsub[] = $item['subscription'];
                }
            }

            if (count($unsub)) {
                $this->db->table('subscriptions')
                    ->filter('subscription', $unsub)
                    ->update([ 'unsubscribed' => date('Y-m-d H:i:s') ]);
            }
            if (count($sub)) {
                $this->db->table('subscriptions')
                    ->filter('subscription', $sub)
                    ->update([ 'unsubscribed' => null ]);
            }

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollback();

            throw $e;
        }
    }
    public function check(array $data, Page $page): void
    {
        $this->checkCaptcha($data, $page->template()->id() . '_' . $page->id());
        $validator = (new Validator())
            ->required('mail', 'subscription.errors.mail.missing')
                ->mail('subscription.errors.mail.invalid');

        $errors = $validator->run($data);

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
        $subscriber = $this->db->one('SELECT subscriber FROM subscribers WHERE mail = ?', [ strtolower($data['mail']) ]);
        $domain = $this->url->getHost();

        if ($subscriber) {
            $token = (new JWT())
                ->setClaim('subscriber', $subscriber)
                ->setClaim('host', $this->url->getHost())
                ->setClaim('type', 'subscriptions')
                ->sign($this->config->getString('SIGNATUREKEY'))
                ->toString($this->config->getString('ENCRYPTIONKEY'));
        }

        $mail = (new Mail(
            $this->config->getString('MAIL_FROM'),
            'Проверка на абонаменти за сайт ' . $domain,
            $this->views->render(
                'subscriptions::subscriptions',
                [
                    'domain'            => $domain,
                    'subscriptionUrl'   => $this->config->getString('SUBSCRIPTIONS_URL'),
                    'token'             => $token ?? null
                ]
            )
        ))
        ->setTo($data['mail']);

        $this->sender->send($mail);
    }
}
