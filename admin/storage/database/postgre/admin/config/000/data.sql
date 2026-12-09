INSERT INTO permissions (perm, created) VALUES ('config', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
UPDATE modules SET classname = '\admin\modules\site\config\ConfigModule' WHERE name = 'config';
INSERT INTO permissions (perm, created) VALUES ('config/master', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;