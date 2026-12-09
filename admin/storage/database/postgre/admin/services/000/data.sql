INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('services', 'services', 1, '\admin\modules\site\services\ServicesModule', 17);
INSERT INTO permissions (perm, created) VALUES ('services', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Услуги','services',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('services/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('services/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('services/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;