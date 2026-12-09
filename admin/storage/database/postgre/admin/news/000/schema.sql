ALTER TABLE news ADD subtitle varchar(1000) NULL;
ALTER TABLE news ADD videos jsonb NULL;
ALTER TABLE news ADD gallery int4 NULL;
ALTER TABLE news ADD CONSTRAINT news_galleries_fk FOREIGN KEY (gallery) REFERENCES galleries(gallery) ON DELETE RESTRICT ON UPDATE RESTRICT;
CREATE TABLE news_files (
    news int4 NOT NULL,
    file int4 NOT NULL,
    pos int4 DEFAULT 0 NOT NULL,
    CONSTRAINT news_files_pk PRIMARY KEY (news,file),
    CONSTRAINT news_files_news_fk FOREIGN KEY (news) REFERENCES news(news) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT news_files_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);
ALTER TABLE news ADD created timestamp NOT NULL;
ALTER TABLE news ADD updated timestamp NULL;