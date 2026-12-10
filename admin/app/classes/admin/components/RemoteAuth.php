<?php

namespace admin\components;

use vakata\authentication\AuthenticationExceptionNotSupported;
use vakata\authentication\Credentials;
use vakata\authentication\oauth\OAuth;
use vakata\authentication\oauth\OAuthExceptionData;
use vakata\authentication\oauth\OAuthExceptionRedirect;
use vakata\authentication\oauth\OAuthExceptionState;
use vakata\authentication\oauth\OAuthExceptionToken;

class RemoteAuth extends OAuth
{
    public function __construct(
        string $authorizeUrl,
        string $tokenUrl,
        string $infoUrl,
        string $publicKey,
        string $privateKey,
        string $callbackUrl,
        ?string $permissions = null,
        string $stateRandom = ''
    )
    {
        $this->grantType = '';
        $this->authorizeUrl = $authorizeUrl;
        $this->tokenUrl = $tokenUrl;
        $this->infoUrl = $infoUrl;

        parent::__construct($publicKey, $privateKey, $callbackUrl, $permissions, $stateRandom);
    }
    protected function extractUserID(array $data): ?string
    {
        return $data['egn'] ?? null;
    }
    /**
     * Authenticate using the supplied credentials. Returns a JWT token or throws an AuthenticationException.
     * @param  array        $data the auth input (ignored in all OAuth classes)
     * @return \vakata\authentication\Credentials
     */
    public function authenticate(array $data = []) : Credentials
    {
        if (!$this->supports($data)) {
            throw new AuthenticationExceptionNotSupported('Invalid URL');
        }
        if (isset($data['error'])) {
            throw new OAuthExceptionToken();
        }
        if (isset($data['code'])) {
            if (!isset($data['state']) || $data['state'] !== $this->state()) {
                throw new OAuthExceptionState();
            }
            $authToken = @file_get_contents($this->tokenUrl, false, stream_context_create([
                'http' => [
                    'method'  => 'POST',
                    'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                    'content' => http_build_query([
                        'client_id'      => $this->publicKey,
                        'redirect_uri'   => $this->callbackUrl,
                        'client_secret'  => $this->privateKey,
                        'code'           => $data['code'],
                        'grant_type'     => $this->grantType
                    ])
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false
                ]
            ]));
            if (!$authToken) {
                throw new OAuthExceptionToken();
            }
            if (json_decode($authToken, true)) {
                $authToken = json_decode($authToken, true);
            }
            else {
                $temp = [];
                parse_str($authToken, $temp);
                $authToken = $temp;
            }
            if (!$authToken || !is_array($authToken) || !isset($authToken['access_token'])) {
                throw new OAuthExceptionToken();
            }
            $authToken = $authToken['access_token'];
            if ($this->authHeader) {
                $user = @file_get_contents($this->infoUrl, false, stream_context_create([
                    'http' => [
                        'header'  => "Authorization: Bearer ".$authToken."\r\n",
                        'ignore_errors' => true
                    ]
                ]));
            } else {
                $user = @file_get_contents(
                    $this->infoUrl . 'access_token=' . rawurlencode($authToken),
                    false,
                    stream_context_create([
                        'ssl' => [
                            'verify_peer' => false,
                            'verify_peer_name' => false
                        ]
                    ])
                );
            }
            if (!$user || !($user = @json_decode($user, true)) || isset($user['error'])) {
                throw new OAuthExceptionData();
            }

            $userID = $this->extractUserID($user);
            if (!isset($userID)) {
                throw new OAuthExceptionData();
            }

            return new Credentials(
                substr(strrchr(get_class($this), '\\'), 1),
                $userID,
                $this->extractUserData($user)
            );
        }
        throw new OAuthExceptionRedirect(
            $this->authorizeUrl .
                'client_id='    . urlencode($this->publicKey) . '&' .
                'scope='        . urlencode($this->permissions) . '&' .
                'redirect_uri=' . urlencode($this->callbackUrl) . '&' .
                'state='        . $this->state()
        );
    }
}
