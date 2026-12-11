INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('directorates', 'directorates', 1, '\admin\modules\site\directorates\DirectoratesModule', 22);
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Териториални дирекции','directorates',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('directorates', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('directorates/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('directorates/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('directorates/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;