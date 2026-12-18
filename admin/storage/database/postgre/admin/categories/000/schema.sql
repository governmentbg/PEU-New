CREATE TABLE categories (
    category serial4 NOT NULL,
    lang int4 NOT NULL,
    title varchar(1000) NOT NULL,
    hidden int2 DEFAULT 0 NOT NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT categories_pk PRIMARY KEY (category),
    CONSTRAINT categories_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE categories_keywords (
    keyword serial4 NOT NULL,
    category int4 NOT NULL,
    title varchar(1000) NOT NULL,
    hidden int2 DEFAULT 0 NOT NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT categories_keywords_pk PRIMARY KEY (keyword),
    CONSTRAINT categories_keywords_category_fk FOREIGN KEY (category) REFERENCES categories(category) ON DELETE RESTRICT ON UPDATE RESTRICT
);