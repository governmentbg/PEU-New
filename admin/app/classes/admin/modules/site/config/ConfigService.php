<?php

declare(strict_types=1);

namespace admin\modules\site\config;

use admin\Jobs;
use vakata\database\DBInterface;
use vakata\user\User;

class ConfigService
{
    public function __construct(protected DBInterface $db, protected Jobs $jobs, protected User $user)
    {
    }
    public function getFields(): array
    {
        if (!$this->user->hasPermission('config/master', true)) {
            return [
                'base' => [
                    'title'             => 'text',
                    'subtitle'          => 'text',
                    'address'           => 'text',
                    'phone'             => 'text',
                    'mail'              => 'text'
                ]
            ];
        }

        return [
            'base' => [
                'logo'              => 'image',
                'logo_right'        => 'image',
                'title'             => 'text',
                'subtitle'          => 'text',
                'address'           => 'text',
                'phone'             => 'text',
                'mail'              => 'text',
                'coordinates'       => 'text',
                'problems_title'    => 'text',
                'problems_url'      => 'text',
                'governance'        => 'checkbox',
                'contacts'          => 'text'
            ],
            'meta'  => [
                'title'                 => 'text',
                'author'                => 'text',
                'robots'                => 'text',
                'keywords'              => 'text',
                'description'           => 'text',
                'prefix'                => 'text',
                'og:type'               => 'text',
                'og:title'              => 'text',
                'og:description'        => 'text',
                'og:locale'             => 'text',
                'og:image'              => 'image',
                'twitter:card'          => 'text',
                'twitter:title'         => 'text',
                'twitter:description'   => 'text',
                'twitter:image'         => 'image'
            ]
        ];
    }
    public function getConfig(): array
    {
        $data = [];

        foreach ($this->db->all('SELECT * FROM cfg') as $item) {
            $data[$item['grp']][$item['key']][$item['lang']] = $item['value'];
        }

        return $data;
    }
    public function getEnabledLangs(): array
    {
        return $this->db->all('SELECT lang FROM site_lang WHERE site = 1', null, 'lang');
    }
    public function getLangs(): array
    {
        return $this->db->all('SELECT lang, local, code FROM languages', null, 'lang');
    }
    public function setConfig(array $data): void
    {
        $this->db->table('site_lang')
            ->filter('site', 1)
            ->delete();
        $langs = $this->getLangs();

        if (isset($data['lang']) && is_array($data['lang'])) {
            foreach ($data['lang'] as $lang => $value) {
                if (isset($langs[$lang]) && (int) $value) {
                    $this->db->table('site_lang')
                        ->insert([
                            'site' => 1,
                            'lang' => $lang
                        ]);
                }
            }
        }

        $fields = $this->getFields();

        $this->db->table('cfg')
            ->delete();

        foreach ($langs as $lang => $code) {
            foreach ($fields as $group => $items) {
                foreach ($items as $field => $type) {
                    if (
                        isset($data[$group][$field][$lang]) &&
                        is_string($data[$group][$field][$lang]) &&
                        strlen(trim($data[$group][$field][$lang]))
                    ) {
                        $this->db->table('cfg')
                            ->insert([
                                'key'   => $field,
                                'lang'  => $lang,
                                'value' => trim($data[$group][$field][$lang]),
                                'grp'   => $group
                            ]);
                    }
                }
            }
        }

        $this->jobs->cacheConfig();
        $this->jobs->cacheClean();
    }
}
