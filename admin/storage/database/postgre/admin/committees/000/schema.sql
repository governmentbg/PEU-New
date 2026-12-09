CREATE TABLE committees (
    committee serial4 NOT NULL,
    lang int4 NOT NULL,
    title varchar(1000) NOT NULL,
    description text NULL,
    members jsonb NOT NULL,
    hidden int2 DEFAULT 0 NOT NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    CONSTRAINT committees_pk PRIMARY KEY (committee),
    CONSTRAINT committees_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE committee_files (
    committee int4 NOT NULL,
    file int4 NOT NULL,
    pos int2 DEFAULT 0 NOT NULL,
    CONSTRAINT committee_files_pk PRIMARY KEY (committee,file),
    CONSTRAINT committee_files_committees_fk FOREIGN KEY (committee) REFERENCES committees(committee) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT committee_files_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);