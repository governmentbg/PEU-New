INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('documents', 'documents', 1, '\admin\modules\site\documents\DocumentsModule', 21);
INSERT INTO permissions (perm, created) VALUES ('documents', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('documents/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('documents/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('documents/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Документи','documents',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');