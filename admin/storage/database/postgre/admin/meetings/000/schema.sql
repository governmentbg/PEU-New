CREATE TABLE meetings (
    meeting serial4 NOT NULL,
    title varchar(255) NOT NULL,
    datefor date NOT NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    description text NULL,
    "content" text NULL,
    hidden int2 DEFAULT 0 NOT NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    lang int4 NOT NULL,
    "type" int2 NOT NULL,
    committee int4 NULL,
    video varchar(1000) NULL,
    video_live varchar(1000) NULL,
    CONSTRAINT meetings_pk PRIMARY KEY (meeting),
    CONSTRAINT meetings_committees_fk FOREIGN KEY (committee) REFERENCES committees(committee) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT meetings_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE meeting_files (
    meeting int4 NOT NULL,
    file int4 NOT NULL,
    pos int2 DEFAULT 0 NOT NULL,
    CONSTRAINT meeting_files_pk PRIMARY KEY (meeting,file),
    CONSTRAINT meeting_files_meetings_fk FOREIGN KEY (meeting) REFERENCES meetings(meeting) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT meeting_files_uploads_fk FOREIGN KEY (file) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);