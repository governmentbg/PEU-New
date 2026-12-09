<?php

declare(strict_types=1);

namespace admin;

use schema\ServicesEntity;
use admin\modules\site\config\ConfigService;
use RuntimeException;
use webadmin\Jobs as BaseJobs;

class Jobs extends BaseJobs
{
    public function __construct(App $app)
    {
        parent::__construct($app);
        $this->app = $app;
        $this->cnf = $app->config();
    }
    public function permissionsSync(): void
    {
        if ($this->app instanceof App) {
            $db = $this->app->db();
            try {
                $data = file_get_contents(
                    $this->cnf->getString('SYNCURL') . '/' . $this->cnf->getString('SITENAME'),
                    false,
                    stream_context_create([
                        'http' => [
                            'method'  => 'GET',
                            'header'    => "Content-type: applications/json\r\nAuthorization: Bearer " .
                                $this->cnf->getString('SYNCTOKEN'),
                        ],
                        'ssl' => [
                            'verify_peer' => false,
                            'verify_peer_name' => false
                        ]
                    ])
                );
                $data = json_decode($data ?: '', true);

                if (!is_array($data)) {
                    throw new RuntimeException('Invalid sync data');
                }

                $db->begin();

                $collectionGroups = [];
                foreach ($db->all('SELECT * FROM collection_groups') as $item) {
                    if (!isset($collectionGroups[$item['grp']])) {
                        $collectionGroups[$item['grp']] = [];
                    }
                    $collectionGroups[$item['grp']][] = [
                        'collection'    => $item['collection'],
                        'rw'            => $item['rw']
                    ];
                }
                $perms = [];

                // Permissions diff
                // foreach ($db->all('SELECT perm FROM permissions') as $item) {
                //     $found = false;
                //     foreach ($data['permissions'] as $value) {
                //         if ((string) $item === (string) $value['name']) {
                //             $found = true;
                //             break;
                //         }
                //     }

                //     if (!$found) {
                //         $db->query('DELETE FROM permissions WHERE perm = ?', [ $item ]);
                //     }
                // }

                foreach ($data['permissions'] as $perm) {
                    // $db->query(
                    //     'INSERT INTO
                    //         permissions (perm, created)
                    //     VALUES
                    //         (?, ?)
                    //     ON CONFLICT (perm)
                    //         DO UPDATE SET
                    //             created = ?',
                    //     [ $perm['name'], date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
                    // );
                    $perms[$perm['permission']] = $perm['name'];
                }

                // Groups diff
                foreach ($db->all('SELECT grp FROM grps') as $item) {
                    $found = false;
                    foreach ($data['groups'] as $value) {
                        if ((int) $item === (int) $value['group']) {
                            $found = true;
                            break;
                        }
                    }

                    if (!$found) {
                        $db->query('DELETE FROM grps WHERE grp = ?', [ $item ]);
                    }
                }
                foreach ($data['groups'] as $group) {
                    $db->query(
                        'INSERT INTO
                            grps (grp, name, created)
                        VALUES
                            (?, ?, ?)
                        ON CONFLICT (grp)
                            DO UPDATE SET
                                name = ?,
                                created = ?',
                        [ $group['group'], $group['name'], date('Y-m-d H:i:s'), $group['name'], date('Y-m-d H:i:s') ]
                    );

                    $currentPerms = array_filter(
                        array_map(
                            function (int $value) use ($perms): ?string {
                                return $perms[$value] ?? null;
                            },
                            $group['permissions']
                        )
                    );
                    if ($currentPerms) {
                        $db->query(
                            'DELETE FROM group_permissions WHERE grp = ? AND perm NOT IN (??)',
                            [
                                $group['group'],
                                $currentPerms
                            ]
                        );
                    }
                    foreach ($group['permissions'] as $perm) {
                        if (isset($perms[$perm])) {
                            $db->query(
                                'INSERT INTO
                                    group_permissions (grp, perm, created)
                                VALUES (?, ?, ?)
                                ON CONFLICT (grp, perm)
                                    DO UPDATE SET
                                        created = ?',
                                [ $group['group'], $perms[$perm], date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
                            );
                        }
                    }
                }
                // Remote users diff
                foreach ($db->all('SELECT egn FROM remote_users') as $item) {
                    $found = false;
                    foreach ($data['users'] as $value) {
                        if ((string) $item === (string) $value['egn']) {
                            $found = true;
                            break;
                        }
                    }

                    if (!$found) {
                        $db->query('DELETE FROM remote_users WHERE egn = ?', [ $item ]);
                    }
                }
                foreach ($data['users'] as $user) {
                    $db->query(
                        'INSERT INTO
                            remote_users (egn, name, mail)
                        VALUES (?, ?, ?)
                        ON CONFLICT (egn)
                            DO UPDATE SET
                                name = ?,
                                mail = ?',
                        [ $user['egn'], $user['name'], $user['mail'], $user['name'], $user['mail'] ]
                    );
                    $uID = $db->one('SELECT usr FROM remote_users WHERE egn = ?', [ $user['egn'] ]);

                    // Remote user groups diff
                    foreach ($db->all('SELECT grp FROM remote_user_groups WHERE usr = ?', [ $uID ]) as $item) {
                        if (!in_array($item, $user['groups'])) {
                            $db->query('DELETE FROM remote_user_groups WHERE grp = ?', [ $item ]);
                        }
                    }

                    foreach ($user['groups'] as $group) {
                        $db->query(
                            'INSERT INTO
                                remote_user_groups (usr, grp)
                            VALUES (?, ?)
                            ON CONFLICT (usr, grp)
                                DO NOTHING',
                            [ $uID, $group ]
                        );
                    }

                    $usr = $db->one(
                        'SELECT usr FROM user_providers WHERE provider = ? AND id = ?',
                        [ 'RemoteAuth', $user['egn'] ]
                    );
                    if ($usr) {
                        // User groups diff
                        foreach ($db->all('SELECT grp FROM user_groups WHERE usr = ?', [ $usr ]) as $item) {
                            if (!in_array($item, $user['groups'])) {
                                $db->query('DELETE FROM user_groups WHERE grp = ?', [ $item ]);
                            }
                        }
                        $first = true;
                        foreach ($user['groups'] as $group) {
                            $db->query(
                                'INSERT INTO
                                    user_groups (usr, grp, main, created)
                                VALUES (?, ?, ?, ?)
                                ON CONFLICT (usr, grp)
                                    DO UPDATE SET
                                        main = ?,
                                        created = ?',
                                [ $usr, $group, (int) $first, date('Y-m-d H:i:s'), (int) $first, date('Y-m-d H:i:s') ]
                            );
                            $first = false;
                        }
                    }
                }

                $db->commit();

                $this->app->cache()->delete('umd_groups');
            } catch (\Throwable $e) {
                $db->rollback();
            }
        }
    }
    public function servicesSync(): void
    {
        if ($this->app instanceof App) {
            $db = $this->app->db(true);
            $this->app->mappers();

            try {
                $db->begin();

                $url = 'https://iisda.government.bg/Services/AdmServices/AdministrativeServices.IntegrationServices/AdmServicesService/AdmServicesService.svc';
                $soapAction   = 'http://iisda.government.bg/AdmServices/IntegrationServices/IAdmServicesService/SearchAdmServices';
                $namespace    = 'http://iisda.government.bg/AdmServices/IntegrationServices';
                $eik = $this->cnf->getString('BULSTAT');

                $xml = <<<XML
                <?xml version="1.0" encoding="utf-8"?>
                <soap:Envelope
                    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
                    xmlns:xsd="http://www.w3.org/2001/XMLSchema"
                    xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
                <soap:Body>
                    <SearchAdmServices xmlns="$namespace">
                        <batchUIC>$eik</batchUIC>
                        <DateAt xsi:nil="true"/>
                        <serviceNumber xsi:nil="true"/>
                    </SearchAdmServices>
                </soap:Body>
                </soap:Envelope>
                XML;

                $resp = file_get_contents($url, false, stream_context_create([
                    'http' => [
                        'method' => 'POST',
                        'header' => [
                            'Content-Type: text/xml; charset=utf-8',
                            'Content-Length: ' . strlen($xml),
                            'SOAPAction: "' . $soapAction . '"',
                        ],
                        'content' => $xml
                    ]
                ]));
                $resp = preg_replace('(^.*?<SearchAdmServicesResult>)', '<SearchAdmServicesResult>', $resp);
                $resp = preg_replace('(</SearchAdmServicesResult>.*)', '</SearchAdmServicesResult>', $resp);

                $resp = json_decode(json_encode(simplexml_load_string($resp)), true) ?? [];
                $data = $resp['AdmServiceBatchDataType'] ?? [];

                /** @var Collection<ServicesEntity> */
                $services = $db->tableMapped('services')
                    ->where('iisda IS NOT NULL')
                    ->collection();
                /** @var MapperInterface<ServicesEntity> */
                $mapper = $db->getMapper('services');

                foreach ($data as $item) {
                    if (isset($item['AdmServiceBatchInfo']['@attributes'])) {
                        /** @var ?ServicesEntity $service */
                        $service = $services->find(function (ServicesEntity $entity) use ($item): bool {
                            return $entity->iisda === (int) $item['AdmServiceBatchInfo']['@attributes']['ServiceNumber'];
                        });

                        if (!$service) {
                            $service = $mapper->entity([], true);
                            $service->iisda = (int) $item['AdmServiceBatchInfo']['@attributes']['ServiceNumber'];
                            $service->created = date('Y-m-d H:i:s');
                        } elseif (
                            isset($item['AdmServiceData']['@attributes']['IsProvided']) &&
                            $item['AdmServiceData']['@attributes']['IsProvided'] === 'false'
                        ) {
                            $mapper->delete($service);
                            continue;
                        }

                        $service->name = $item['AdmServiceBatchInfo']['@attributes']['Name'];
                        $service->description = $item['AdmServiceData']['Description'] ?? null;
                        $service->url = $item['AdmServiceBatchInfo']['@attributes']['ProvisionEAddress'] ?? null;
                        $code = explode(
                            '/', 
                            $item['AdmServiceBatchInfo']['@attributes']['PublicBatchPreviewUrl']
                        );
                        $service->code = end($code);

                        $methods = [];
                        if (isset($item['AdmServiceBatchInfo']['ServiceApplicationMethods']['Method'])) {
                            if (!is_array($item['AdmServiceBatchInfo']['ServiceApplicationMethods']['Method'])) {
                                $methods[] = $item['AdmServiceBatchInfo']['ServiceApplicationMethods']['Method'];
                            } else {
                                $methods = $item['AdmServiceBatchInfo']['ServiceApplicationMethods']['Method'];
                            }
                        }
                        $service->digital = in_array('ApplicationByEPortal', $methods);
                        $service->section = $item['AdmServiceData']['@attributes']['SectionName'] ?? null;
                        $service->subsection = $item['AdmServiceData']['@attributes']['SubsectionName'] ??
                            ($item['AdmServiceData']['@attributes']['SectionName'] ?? null);

                        if ($service->modified) {
                            $service->updated = date('Y-m-d H:i:s');
                        }

                        $mapper->save($service);
                    }
                }

                $db->commit();
            } catch (\Throwable $e) {
                $db->rollback();
            }
        }
    }
    public function cacheConfig(): void
    {
        if ($this->app instanceof App && $cache = $this->app->cachePublic()) {
            $config = $this->app->di()->instance(ConfigService::class);

            $cache->set('config', $config->getConfig());
        }
    }
}
