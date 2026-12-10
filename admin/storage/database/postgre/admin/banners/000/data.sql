INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('banners', 'banners', 1, '\admin\modules\site\banners\BannersModule', 11);
INSERT INTO permissions (perm, created) VALUES ('banners', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('banners/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('banners/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('banners/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;