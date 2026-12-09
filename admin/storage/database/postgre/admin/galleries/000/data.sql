UPDATE modules SET classname = '\admin\modules\site\galleries\GalleriesModule' WHERE name = 'galleries';
INSERT INTO permissions (perm, created) VALUES ('galleries', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('galleries/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('galleries/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;