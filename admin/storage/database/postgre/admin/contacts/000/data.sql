INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('contacts', 'contacts', 1, '\admin\modules\site\contacts\ContactsModule', 26);

INSERT INTO permissions (perm, created) VALUES ('contacts', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('contacts/create', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('contacts/update', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;
INSERT INTO permissions (perm, created) VALUES ('contacts/delete', NOW()) ON CONFLICT (perm) DO UPDATE SET created = excluded.created;