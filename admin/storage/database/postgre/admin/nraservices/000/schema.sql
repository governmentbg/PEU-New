CREATE TABLE nraservices (
    service serial4 NOT NULL,
    lang int4 NOT NULL,
    title varchar(1000) NOT NULL,
    services text NULL,
    hidden smallint NOT NULL DEFAULT '0', 
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT nraservices_pk PRIMARY KEY (service),
    CONSTRAINT contacts_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);

CREATE TABLE IF NOT EXISTS nraservices_keywords (
  service int4  NOT NULL,
  keyword int4  NOT NULL,
  PRIMARY KEY (service,keyword),
  CONSTRAINT FK_NRASERVICEKEYWORDS_SERVICE FOREIGN KEY (service) REFERENCES nraservices (service),
  CONSTRAINT FK_NRASERVICEKEYWORDS_KEYWORD FOREIGN KEY (keyword) REFERENCES categories_keywords (keyword)
);