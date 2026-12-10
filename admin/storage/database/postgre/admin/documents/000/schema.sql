CREATE TABLE documents (
    "document" serial4 NOT NULL,
    lang int4 NOT NULL,
    datefor date NOT NULL,
    title varchar(1000) NOT NULL,
    "content" text NULL,
    hidden int2 DEFAULT 0 NOT NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT documents_pk PRIMARY KEY ("document"),
    CONSTRAINT documents_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE document_files (
    "document" int4 NOT NULL,
    file int4 NOT NULL,
    pos int4 DEFAULT 0 NOT NULL,
    CONSTRAINT document_files_pk PRIMARY KEY ("document",file),
    CONSTRAINT document_files_documents_fk FOREIGN KEY ("document") REFERENCES documents("document") ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT document_files_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE document_tags (
    "document" int4 NOT NULL,
    tag int4 NOT NULL,
    CONSTRAINT document_tags_pk PRIMARY KEY ("document",tag),
    CONSTRAINT document_tags_documents_fk FOREIGN KEY ("document") REFERENCES documents("document") ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT document_tags_tags_fk FOREIGN KEY (tag) REFERENCES tags(tag) ON DELETE RESTRICT ON UPDATE RESTRICT
);
