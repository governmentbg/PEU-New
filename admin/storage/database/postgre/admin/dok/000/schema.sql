CREATE TABLE docregulations (
    regulation serial4 NOT NULL,
    lang int4 NOT NULL,
    name varchar(1000) NOT NULL,
    hidden smallint NOT NULL DEFAULT '0', 
    CONSTRAINT docregulation_pk PRIMARY KEY (regulation),
    CONSTRAINT docregulation_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);

CREATE TABLE docalendar (
    calendar serial4 NOT NULL,
    lang int4 NOT NULL,
    regulation int4 NOT NULL,
    name varchar(1000) NOT NULL,
    long_name varchar(2000) NOT NULL,
    description text,
    event_date date NOT NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    next_workday timestamp NULL,
    hidden smallint NOT NULL DEFAULT '0', 
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT docalendar_pk PRIMARY KEY (calendar),
    CONSTRAINT docalendar_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT docalendar_regulation_fk FOREIGN KEY (regulation) REFERENCES docregulations(regulation) ON DELETE RESTRICT ON UPDATE RESTRICT
);

CREATE TABLE IF NOT EXISTS docalendar_keywords (
  calendar int4  NOT NULL,
  keyword int4  NOT NULL,
  PRIMARY KEY (calendar,keyword),
  CONSTRAINT FK_DOCALENDARKEYWORDS_CALENDAR FOREIGN KEY (calendar) REFERENCES docalendar (calendar),
  CONSTRAINT FK_FK_DOCALENDARKEYWORDS_KEYWORD FOREIGN KEY (keyword) REFERENCES categories_keywords (keyword)
);