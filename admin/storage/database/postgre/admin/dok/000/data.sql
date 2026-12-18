INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('dokRegulation', 'dokRegulation', 1, '\admin\modules\site\dokRegulation\DokregulationModule', 28);
INSERT INTO permissions (perm, created) VALUES ('dokRegulation', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('dokRegulation/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('dokRegulation/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('dokRegulation/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;


INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('dok', 'dok', 1, '\admin\modules\site\dok\DokModule', 28);
INSERT INTO permissions (perm, created) VALUES ('dok', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Данъчно - осигурителен календар','dok',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('dok/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('dok/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('dok/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;


INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за данък върху застрахователните премии');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за корпоративното подоходно облагане');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за статистика на вътрешносъюзната търговия със стоки');
INSERT INTO docregulations(lang, name) VALUES(1, 'Наредба № Н-18 от 13.12.2006');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за бюджета на държавното обществено осигуряване');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за здравното осигуряване');
INSERT INTO docregulations(lang, name) VALUES(1, 'Кодекс на труда');
INSERT INTO docregulations(lang, name) VALUES(1, 'Наредбата за обществено осигуряване на самоосигуряващите се лица, българските граждани на работа в чужбина и морските лица');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за ДДС');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за данъците върху доходите на физическите лица');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за местните данъци и такси');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за хазарта');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за бюджета на НЗОК');
INSERT INTO docregulations(lang, name) VALUES(1, 'Закон за гарантираните вземания на работниците и служителите при несъстоятелност на работодателя');
INSERT INTO docregulations(lang, name) VALUES(1, 'Кодекс за социално осигуряване');
INSERT INTO docregulations(lang, name) VALUES(1, 'Наредба № Н-13 от 17.12.2019');
