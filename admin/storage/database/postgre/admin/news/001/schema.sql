ALTER TABLE news ADD top int2 DEFAULT 0 NOT NULL;
ALTER TABLE news DROP CONSTRAINT fk_news_image;
ALTER TABLE news DROP CONSTRAINT news_galleries_fk;
ALTER TABLE news DROP COLUMN image;
ALTER TABLE news DROP COLUMN gallery;
CREATE TABLE news_images (
    news int4 NOT NULL,
    file int4 NOT NULL,
    pos int4 DEFAULT 0 NOT NULL,
    CONSTRAINT news_images_pk PRIMARY KEY (news,file),
    CONSTRAINT news_images_news_fk FOREIGN KEY (news) REFERENCES news(news) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT news_images_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);
