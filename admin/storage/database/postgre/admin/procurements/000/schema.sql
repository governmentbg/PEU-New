CREATE TABLE procurement_types (
    "type" serial4 NOT NULL,
    "name" varchar(255) NOT NULL,
    CONSTRAINT procurement_types_pk PRIMARY KEY ("type")
);
CREATE TABLE procurements (
    procurement serial4 NOT NULL,
    title varchar(1000) NOT NULL,
    datefor date NOT NULL,
    status int2 DEFAULT 0 NOT NULL,
    "type" int4 NOT NULL,
    description varchar(1000) NULL,
    "content" text NULL,
    hidden int2 DEFAULT 0 NOT NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT procurements_pk PRIMARY KEY (procurement),
    CONSTRAINT procurements_procurement_types_fk FOREIGN KEY ("type") REFERENCES procurement_types("type") ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE procurement_files (
    procurement int4 NOT NULL,
    file int4 NOT NULL,
    pos int2 DEFAULT 0 NOT NULL,
    CONSTRAINT procurement_files_pk PRIMARY KEY (procurement,file),
    CONSTRAINT procurement_files_procurements_fk FOREIGN KEY (procurement) REFERENCES procurements(procurement) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT procurement_files_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);