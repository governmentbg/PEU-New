CREATE TABLE remote_users (
    usr serial4 NOT NULL,
    egn varchar(10) NOT NULL,
    "name" varchar(255) NOT NULL,
    mail varchar(255) NOT NULL,
    CONSTRAINT remote_users_pk PRIMARY KEY (usr)
);
CREATE TABLE remote_user_groups (
    usr int4 NOT NULL,
    grp int4 NOT NULL,
    CONSTRAINT remote_user_groups_pk PRIMARY KEY (usr,grp),
    CONSTRAINT remote_user_groups_remote_users_fk FOREIGN KEY (usr) REFERENCES remote_users(usr) ON DELETE CASCADE ON UPDATE RESTRICT,
    CONSTRAINT remote_user_groups_grps_fk FOREIGN KEY (grp) REFERENCES grps(grp) ON DELETE CASCADE ON UPDATE RESTRICT
);
ALTER TABLE remote_users ADD CONSTRAINT remote_users_unique UNIQUE (egn);