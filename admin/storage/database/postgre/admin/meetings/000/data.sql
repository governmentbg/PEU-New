INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('meetings', 'meetings', 1, '\admin\modules\site\meetings\MeetingsModule', 16);
INSERT INTO permissions (perm, created) VALUES ('meetings', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Заседания','meetings',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('meetings/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('meetings/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('meetings/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;