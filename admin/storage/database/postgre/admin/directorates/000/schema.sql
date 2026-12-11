CREATE TABLE directorates (
    directorate serial4 NOT NULL,
    title varchar(1000) NOT NULL,
    "functions" text NULL,
    director text NULL,
    employees text NULL,
    hidden int2 DEFAULT 0 NOT NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    items jsonb NULL,
    CONSTRAINT directorates_pk PRIMARY KEY (directorate)
);
