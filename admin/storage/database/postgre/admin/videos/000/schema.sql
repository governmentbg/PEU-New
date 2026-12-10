CREATE TABLE videos (
    video serial4 NOT NULL,
    lang int4 NOT NULL,
    fordate date NOT NULL,
    title varchar(1000) DEFAULT ''::character varying NOT NULL,
    file int4 NULL,
    image int4 NULL,
    url varchar(1000) NULL,
    "content" text NOT NULL,
    hidden int2 DEFAULT '0'::smallint NOT NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    CONSTRAINT videos_pkey PRIMARY KEY (video),
    CONSTRAINT fk_videos_file FOREIGN KEY (file) REFERENCES uploads(id),
    CONSTRAINT fk_videos_image FOREIGN KEY (image) REFERENCES uploads(id),
    CONSTRAINT fk_videos_language FOREIGN KEY (lang) REFERENCES languages(lang)
);
CREATE TABLE video_files (
    video int4 NOT NULL,
    file int4 NOT NULL,
    pos int4 DEFAULT 0 NOT NULL,
    CONSTRAINT video_files_pk PRIMARY KEY (video,file),
    CONSTRAINT video_files_video_fk FOREIGN KEY (video) REFERENCES videos(video) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT video_files_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE video_tags (
    video int4 NOT NULL,
    tag int4 NOT NULL,
    CONSTRAINT video_tags_pkey PRIMARY KEY (video, tag),
    CONSTRAINT fk_video_tags_video FOREIGN KEY (video) REFERENCES videos(video),
    CONSTRAINT fk_video_tags_tag FOREIGN KEY (tag) REFERENCES tags(tag)
);
ALTER TABLE videos ADD created timestamp NOT NULL;
ALTER TABLE videos ADD updated timestamp NULL;
ALTER TABLE videos ADD poster varchar(1000) NULL;
ALTER TABLE videos ADD alt varchar(1000) NULL;
ALTER TABLE videos ADD image_alt varchar(1000) NULL;
