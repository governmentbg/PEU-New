INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('messages', 'messages', 1, '\admin\modules\site\messages\MessagesModule', 12);
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Съобщения','messages',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('messages', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('messages/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('messages/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('messages/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
