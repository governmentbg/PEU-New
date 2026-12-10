CREATE TABLE banners (
    banner serial4 NOT NULL,
    title varchar(255) NOT NULL,
    lang int4 NOT NULL,
    CONSTRAINT banners_pk PRIMARY KEY (banner),
    CONSTRAINT banners_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE banner_images (
    banner int4 NOT NULL,
    image int4 NOT NULL,
    title varchar(255) NOT NULL,
    url varchar(1000) NULL,
    pos int2 DEFAULT 0 NOT NULL,
    CONSTRAINT banner_images_pk PRIMARY KEY (banner,image),
    CONSTRAINT banner_images_banners_fk FOREIGN KEY (banner) REFERENCES banners(banner) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT banner_images_uploads_fk FOREIGN KEY (image) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);