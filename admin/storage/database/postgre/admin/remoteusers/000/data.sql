INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('remoteusers', 'remoteusers', 1, '\admin\modules\system\remoteusers\RemoteusersModule', 100);
INSERT INTO permissions (perm, created) VALUES ('remoteusers/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('remoteusers/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('remoteusers/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;