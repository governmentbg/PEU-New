CREATE TABLE towns (
    town serial4 NOT NULL,
    lang int4 NOT NULL,
    "name" varchar(255) NOT NULL,
    coordinates jsonb NOT NULL,
    mayor varchar(255) NULL,
    phones jsonb NULL,
    mails jsonb NULL,
    content text NULL,
    hidden int2 DEFAULT '0'::smallint NOT NULL,
    main int2 DEFAULT '0'::smallint NOT NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT towns_pk PRIMARY KEY (town),
    CONSTRAINT towns_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE town_images (
    town int4 NOT NULL,
    file int4 NOT NULL,
    pos int2 DEFAULT 0 NOT NULL,
    CONSTRAINT town_images_pk PRIMARY KEY (town,file),
    CONSTRAINT town_images_towns_fk FOREIGN KEY (town) REFERENCES towns(town) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT town_images_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);