CREATE TABLE messages (
    message serial4 NOT NULL,
    lang int4 NOT NULL,
    fordate date NOT NULL,
    title varchar(1000) DEFAULT ''::character varying NOT NULL,
    "content" text NOT NULL,
    hidden int2 DEFAULT '0'::smallint NOT NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    CONSTRAINT messages_pkey PRIMARY KEY (message),
    CONSTRAINT fk_messages_language FOREIGN KEY (lang) REFERENCES languages(lang)
);
ALTER TABLE messages ADD created timestamp NOT NULL;
ALTER TABLE messages ADD updated timestamp NULL;
ALTER TABLE messages ADD top int2 DEFAULT '0'::smallint NOT NULL;