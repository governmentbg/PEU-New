CREATE TABLE contacts (
    contact serial4 NOT NULL,
    lang int4 NOT NULL,
    town int4 NOT NULL,
    title varchar(255) NOT NULL,
    coordinates text NOT NULL,
    address text,
    phones text,
    emails text,
    worktime text,
    links text,
    site int  DEFAULT NULL,
    hidden smallint NOT NULL DEFAULT '0', 
    CONSTRAINT contacts_pk PRIMARY KEY (contact),
    CONSTRAINT contacts_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT contacts_site_fk FOREIGN KEY (site) REFERENCES sites (site) ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE IF NOT EXISTS contacts_keywords (
  contact int4  NOT NULL,
  keyword int4  NOT NULL,
  PRIMARY KEY (contact,keyword),
  CONSTRAINT FK_CONTACTSKEYWORDS_CONTACT FOREIGN KEY (contact) REFERENCES contacts (contact),
  CONSTRAINT FK_CONTACTSKEYWORDS_KEYWORD FOREIGN KEY (keyword) REFERENCES categories_keywords (keyword)
);