INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('jobs', 'jobs', 1, '\admin\modules\site\jobs\JobsModule', 29);
INSERT INTO permissions (perm, created) VALUES ('jobs', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Обявления за подбор','jobs',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('jobs/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('jobs/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('jobs/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;