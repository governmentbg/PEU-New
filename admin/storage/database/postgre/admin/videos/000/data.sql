INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('videos', 'videos', 1, '\admin\modules\site\videos\VideosModule', 10);
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Видео галерии','videos',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('videos', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('videos/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('videos/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('videos/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
