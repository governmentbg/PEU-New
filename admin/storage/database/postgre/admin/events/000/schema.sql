CREATE TABLE events (
    event serial4 NOT NULL,
    lang int4 NOT NULL,
    title varchar(1000) NOT NULL,
    image int4 NULL,
    gallery int4 NULL,
    description text NULL,
    "content" text NOT NULL,
    place varchar(255) NULL,
    hidden int2 DEFAULT '0'::smallint NOT NULL,
    date_start date NOT NULL,
    date_end date NULL,
    hours jsonb NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT events_pkey PRIMARY KEY (event),
    CONSTRAINT events_image_fk FOREIGN KEY (image) REFERENCES uploads(id),
    CONSTRAINT events_language_fk FOREIGN KEY (lang) REFERENCES languages(lang),
    CONSTRAINT events_gallery_fk FOREIGN KEY (gallery) REFERENCES galleries(gallery) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE event_files (
    event int4 NOT NULL,
    file int4 NOT NULL,
    pos int4 DEFAULT 0 NOT NULL,
    CONSTRAINT event_files_pk PRIMARY KEY (event,file),
    CONSTRAINT event_files_event_fk FOREIGN KEY (event) REFERENCES events(event) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT event_files_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);