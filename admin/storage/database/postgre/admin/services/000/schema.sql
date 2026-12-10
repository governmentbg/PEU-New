CREATE TABLE services (
    service serial4 NOT NULL,
    iisda int8 NULL,
    url varchar(1000) NULL,
    "name" varchar(1000) NOT NULL,
    description text NULL,
    "section" varchar(1000) NULL,
    subsection varchar(1000) NULL,
    code varchar(10) NULL,
    digital int2 DEFAULT 0 NOT NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT services_pk PRIMARY KEY (service)
);