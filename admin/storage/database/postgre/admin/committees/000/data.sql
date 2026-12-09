INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('committees', 'committees', 1, '\admin\modules\site\committees\CommitteesModule', 15);
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Комисии','committees',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('committees', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('committees/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('committees/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('committees/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;