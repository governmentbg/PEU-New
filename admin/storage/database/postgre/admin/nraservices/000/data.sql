INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('nraservices', 'nraservices', 1, '\admin\modules\site\nraservices\ServicesModule', 27);
INSERT INTO permissions (perm, created) VALUES ('nraservices', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Услуги','nraservices',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('nraservices/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('nraservices/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('nraservices/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;