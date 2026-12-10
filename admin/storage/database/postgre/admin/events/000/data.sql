INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('events', 'events', 1, '\admin\modules\site\events\EventsModule', 13);
INSERT INTO templates (name,base,is_default,child_default,widgets,zones) VALUES ('Събития','events',0,NULL,'{"widget_main":{"__hidden":"0","__zone":"main"}}','["main"]');
INSERT INTO permissions (perm, created) VALUES ('events', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('events/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('events/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('events/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;