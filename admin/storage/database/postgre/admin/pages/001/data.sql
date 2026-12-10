INSERT INTO menus (name, slug, is_default, site, lang, items) VALUES ('Горно меню', 'menu_top', 0, 1, 1, '[]');
INSERT INTO menus (name, slug, is_default, site, lang, items) VALUES ('Top menu', 'menu_top', 0, 1, 2, '[]');
ALTER TABLE log_system ADD ip varchar(45) NOT NULL;
ALTER TABLE log_system ADD ua varchar(512) NOT NULL;
