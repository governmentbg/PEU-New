<?php

declare(strict_types=1);

namespace admin;

use admin\components\Journal;
use admin\components\RemoteAuth;
use webadmin\App as BaseApp;
use base\middleware\ClientIP;
use RuntimeException;
use vakata\authentication\Credentials;
use vakata\authentication\Manager;
use vakata\config\Config;
use vakata\http\Request;
use vakata\http\Response;
use vakata\migrations\Migrations;
use vakata\user\Provider;
use vakata\user\UserException;

class App extends BaseApp
{
    public static function init(): self
    {
        $schema = $_SERVER['APP_TENANT'] ?? null;

        if (!isset($schema)) {
            throw new RuntimeException('Invalid schema');
        }

        /** @psalm-suppress InvalidArgument */
        return new self(
            (require __DIR__ . '/../../../env/' . $schema . '.php') ??
                Config::parseEnvFile(__DIR__ . '/../../../env/' . $schema)
        );
    }

    public function defaults(): array
    {
        $dir = realpath(__DIR__ . '/../../../') ?: throw new \RuntimeException();
        return array_merge(
            parent::defaults(),
            [
                'SYNCURL'       => '',
                'POSTCURL'      => '',
                'SITENAME'      => '',
                'SYNCTOKEN'     => '',
                'GROUP_ADMINS'  => NULL,
                'BULSTAT'       => ''
            ]
        );
    }
    public function auth(): Manager
    {
        if ($this->container->has(Manager::class)) {
            return $this->container->get(Manager::class);
        }
        $cache = $this->cache();
        $dbc   = $this->db();
        $usrm  = $this->users();

        $providers = $cache->getSet(
            'authproviders',
            function () use ($dbc) {
                return $dbc->all(
                    "SELECT * FROM authentication WHERE disabled = 0 ORDER BY position, authentication"
                );
            },
            3600 * 24
        );

        $auth = new Manager();
        $passwordKey = $this->config->getString('PASSWORDKEY');

        foreach ($providers as $provider) {
            $skip = false;
            $inst = null;
            if (isset($provider['conditions']) && $provider['conditions']) {
                $conditions = json_decode($provider['conditions'], true) ?? [];
                if (isset($conditions['ip']) && is_array($conditions['ip']) && !ClientIP::check($conditions['ip'])) {
                    $skip = true;
                }
            }
            $settings = @json_decode($provider['settings'], true);
            if (!$settings) {
                $settings = [];
            }
            switch ($provider['authenticator']) {
                case 'Password':
                    $inst = new \vakata\authentication\password\PasswordDatabase(
                        $dbc,
                        'user_providers',
                        $settings,
                        [
                            'username' => 'id',
                            'password' => 'data'
                        ],
                        [
                            'provider' => 'PasswordDatabase'
                        ],
                        $passwordKey
                    );
                    break;
                case 'Certificate':
                    $inst = new \vakata\authentication\certificate\Certificate();
                    break;
                case 'CertificateAdvanced':
                    $inst = new \vakata\authentication\certificate\CertificateAdvanced($settings);
                    break;
                case 'LDAP':
                    $inst = new \vakata\authentication\ldap\LDAP(
                        $settings['host'],
                        $settings['base'] ?? null,
                        $settings['user'] ?? null,
                        $settings['pass'] ?? null,
                        array_map('trim', array_filter(explode(',', $settings['attr'] ?? '')))
                    );
                    break;
                case 'SMTP':
                    $inst = new \vakata\authentication\mail\SMTP($settings['host']);
                    break;
                case 'AzureAD':
                    $inst = new \vakata\authentication\oauth\AzureAD(
                        $settings['public'],
                        $settings['private'],
                        $settings['callbackUrl'],
                        $settings['permissions'] ?? null,
                        $settings['tenant'] ?? 'common',
                    );
                    break;
                case 'Facebook':
                    $inst = new \vakata\authentication\oauth\Facebook(
                        $settings['public'],
                        $settings['private'],
                        $settings['callbackUrl'],
                        $settings['permissions'] ?? null
                    );
                    break;
                case 'Github':
                    $inst = new \vakata\authentication\oauth\Github(
                        $settings['public'],
                        $settings['private'],
                        $settings['callbackUrl'],
                        $settings['permissions'] ?? null
                    );
                    break;
                case 'Google':
                    $inst = new \vakata\authentication\oauth\Google(
                        $settings['public'],
                        $settings['private'],
                        $settings['callbackUrl'],
                        $settings['permissions'] ?? null
                    );
                    break;
                case 'LinkedIn':
                    $inst = new \vakata\authentication\oauth\Linkedin(
                        $settings['public'],
                        $settings['private'],
                        $settings['callbackUrl'],
                        $settings['permissions'] ?? null
                    );
                    break;
                case 'Microsoft':
                    $inst = new \vakata\authentication\oauth\Microsoft(
                        $settings['public'],
                        $settings['private'],
                        $settings['callbackUrl'],
                        $settings['permissions'] ?? null
                    );
                    break;
                case 'StampIT':
                    $inst = new \vakata\authentication\oauth\StampIT(
                        $settings['public'],
                        $settings['private'],
                        $settings['callbackUrl'],
                        $settings['permissions'] ?? null
                    );
                    break;
                case 'EAuth':
                    $inst = new \vakata\authentication\saml\EAuth(
                        $settings['providerID'],
                        $settings['serviceID'],
                        $settings['callbackUrl'],
                        $settings['metaURL'],
                        $settings['privatePEM'],
                        $settings['certificatePEM'],
                        $settings['remotePEM']
                    );
                    break;
                case 'AppleID':
                    $inst = new \vakata\authentication\oauth\AppleID(
                        $settings['teamID'],
                        $settings['keyID'],
                        $settings['public'],
                        $settings['private'],
                        $settings['callbackUrl'],
                        $settings['permissions'] ?? null
                    );
                    break;
                case 'RemoteAuth':
                    $inst = new RemoteAuth(
                        $settings['authorizeUrl'],
                        $settings['tokenUrl'],
                        $settings['infoUrl'],
                        $settings['public'],
                        $settings['private'],
                        $this->url()->get($this->config->getString('LOGIN_URL') . '/oauth', [], true),
                        $settings['permissions'] ?? null
                    );
                    break;
                default:
                    // unknown authenticator - continue
                    break;
            }
            if ($inst) {
                $auth->addProvider($inst, $skip ? false : true);
            }
        }

        $auth->addCallback(function (Credentials $credentials) use ($dbc, $usrm) {
            $jobs = new Jobs($this);
            $jobs->permissionsSync();
            try {
                $user = $usrm->getUserByProviderID($credentials->getProvider(), $credentials->getID());
                foreach ($user->getGroups() as $group) {
                    $user->deleteGroup($group);
                }

            } catch (UserException $e) {
                $user = new \vakata\user\User(
                    '',
                    [
                        'name' => $credentials->get('name', ''),
                        'mail' => $credentials->get('mail', '')
                    ]
                );
                $user->addProvider(new Provider($credentials->getProvider(), $credentials->getID()));
                $usrm->saveUser($user);

                $dbc->query('INSERT INTO user_site (usr, site) VALUES (?, ?)', [ $user->getID(), 1 ]);
            }

            $data = $credentials->getData();

            $user->disabled = (int) $data['disabled'];

            foreach ($data['groups'] as $group) {
                $user->addGroup($usrm->getGroup((string) $group));
            }

            $langs = $dbc->all('SELECT lang FROM site_lang WHERE site = 1');
            $dbc->query('DELETE FROM user_lang WHERE lang NOT IN (??) AND usr = ?', [ $langs, $user->getID() ]);
            foreach ($langs as $lang) {
                $dbc->query(
                    'INSERT INTO user_lang (usr, lang) VALUES (?, ?) ON CONFLICT (usr, lang) DO NOTHING',
                    [ $user->getID(), $lang ]
                );
            }

            $usrm->saveUser($user);

            $this->cache()->delete('user-' . $user->getID());

            $this->journalLog()->log('Вход в системата', [ 'usr' => $user->getID() ]);

            return new Credentials(
                $credentials->getProvider(),
                $credentials->getID(),
                array_filter([
                    'name' => $credentials->get('name', null),
                    'mail' => $credentials->get('mail', null)
                ])
            );
        });
        $this->container->register($auth);
        return $auth;
    }
    public function mappers(): void
    {
        parent::mappers();
    }
    public function middleware(string $class): callable
    {
        switch ($class) {
            case \base\middleware\CSP::class:
                return new \base\middleware\CSP(
                    $this->views(),
                    [
                        'default-src'    => "'self'",
                        'script-src'     => ["'self'", "'nonce-{__NONCE__}'"],
                        'style-src'      => ["'self'", "'nonce-{__NONCE__}'"],
                        'img-src'        => ["'self'", "data:", "blob:", "https://*.openstreetmap.org"],
                        'font-src'       => ["'self'", "data:"],
                        'frame-src'      => ["'self'"],
                        'style-src-elem' => ["'self'", "'nonce-{__NONCE__}'"],
                        'style-src-attr' => ["'self'", "'nonce-{__NONCE__}'" , "'unsafe-inline'"],
                    ],
                    'csp-report'
                );
            case \admin\middleware\Auth::class:
                return new \admin\middleware\Auth(
                    $this->journalLog(),
                    $this->auth(),
                    $this->views(),
                    $this->config->getString('LOGIN_URL'),
                    array_filter([
                        $this->config->getString('LOGIN_URL') . '/forgot' =>
                            $this->config->getInt('FORGOT_PASSWORD') ?
                                'common.login.forgot' :
                                null,
                        $this->config->getString('LOGIN_URL') . '/register' =>
                            $this->config->getInt('REGISTER_PASSWORD') ?
                                'common.login.register' :
                                null
                    ]),
                    $this->config->getBool('BASIC_AUTH')
                );
            default:
                return parent::middleware($class);
        }
    }
    public function migrations(bool $test = false): Migrations
    {
        return new Migrations(
            $this->db(),
            $this->config->getString('STORAGE_DATABASE') . '/' . $this->db()->driverName(),
            array_filter([
                'base',
                'webadmin/_core',
                $this->config->getBool('FEATURE_CMS')       ? 'webadmin/cms' : null,
                $this->config->getBool('FEATURE_HELP')      ? 'webadmin/help' : null,
                $this->config->getBool('FEATURE_MESSAGING') ? 'webadmin/messaging' : null,
                $this->config->getBool('FEATURE_EKATTE')    ? 'webadmin/ekatte' : null,
                $this->config->getString('APPNAME'),
                $test ? 'test' : '',
                'admin'
            ])
        );
    }
    public function middlewares(): array
    {
        return [
            "MIDDLEWARE_HEALTH" => \webadmin\middleware\Health::class,
            "MIDDLEWARE_GZIP" => \base\middleware\Gzip::class,
            "MIDDLEWARE_LOGGER" => \webadmin\middleware\Logger::class,
            "MIDDLEWARE_CLIENTIP" => \base\middleware\ClientIP::class,
            "MIDDLEWARE_SESSION" => \base\middleware\Session::class,
            "MIDDLEWARE_USER" => \webadmin\middleware\User::class,
            "MIDDLEWARE_CERT" => \webadmin\middleware\Cert::class,
            "MIDDLEWARE_MINIFY" => \base\middleware\Minify::class,
            "MIDDLEWARE_FIXER" => \base\middleware\Fixer::class,
            "MIDDLEWARE_USERDECORATOR" => \webadmin\middleware\UserDecorator::class,
            "MIDDLEWARE_PUSHNOTIFICATIONS" => \webadmin\middleware\PushNotifications::class,
            "MIDDLEWARE_HTTPS" => \base\middleware\HTTPS::class,
            "MIDDLEWARE_CSP" => \base\middleware\CSP::class,
            "MIDDLEWARE_FP" => \base\middleware\FP::class,
            "MIDDLEWARE_PP" => \base\middleware\PP::class,
            "MIDDLEWARE_RATELIMIT" => \webadmin\middleware\Ratelimit::class,
            "MIDDLEWARE_IDS" => \base\middleware\IDS::class,
            "MIDDLEWARE_CSRF" => \webadmin\middleware\CSRF::class,
            "MIDDLEWARE_CORS" => \base\middleware\CORS::class,
            "MIDDLEWARE_INTL" => \webadmin\middleware\Intl::class,
            "MIDDLEWARE_RESTORE" => \webadmin\middleware\Restore::class,
            "MIDDLEWARE_REGISTER" => \webadmin\middleware\Register::class,
            "MIDDLEWARE_BASIC" => \webadmin\middleware\Basic::class,
            "MIDDLEWARE_AUTH" => \admin\middleware\Auth::class,
            "MIDDLEWARE_TFA" => \webadmin\middleware\TFA::class,
            "MIDDLEWARE_MAINTENANCE" => \webadmin\middleware\Maintenance::class,
            "MIDDLEWARE_TRANSACTION" => \base\middleware\Transaction::class,
            "MIDDLEWARE_UPLOADS" => \webadmin\middleware\Uploads::class
        ];
    }
    protected function journalLog(): Journal
    {
        if ($this->container->has(Journal::class)) {
            return $this->container->get(Journal::class);
        }
        $journal = new Journal($this->db(true), ClientIP::ip(), $this->req()->getHeaderLine('User-Agent'));

        $this->container->register($journal);

        return $journal;
    }
    public function core(Request $req): Response
    {
        $this->journalLog();

        return parent::core($req);
    }
}
