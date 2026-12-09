CREATE TABLE cfg (
    "key" varchar(255) NOT NULL,
    lang int4 NOT NULL,
    value varchar(2000) NOT NULL,
    grp varchar(255) NOT NULL,
    CONSTRAINT cfg_pk PRIMARY KEY (key, lang, grp),
    CONSTRAINT cfg_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);