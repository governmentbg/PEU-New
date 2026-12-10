UPDATE modules SET classname = '\admin\modules\site\news\NewsModule' WHERE name = 'news';
INSERT INTO permissions (perm, created) VALUES ('news', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('news/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('news/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('news/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;