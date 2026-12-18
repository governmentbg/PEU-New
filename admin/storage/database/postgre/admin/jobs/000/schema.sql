CREATE TABLE jobs (
    job serial4 NOT NULL,
    lang int4 NOT NULL,
    title varchar(1000) NOT NULL,
    upload int4 NOT NULL,
    hidden int2 DEFAULT '0'::smallint NOT NULL,
    fordate date NOT NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    status int4 NOT NULL,
    approved_candidates int4,
    CONSTRAINT jobs_pkey PRIMARY KEY (job),
    CONSTRAINT fk_jobs_language FOREIGN KEY (lang) REFERENCES languages(lang),
    CONSTRAINT fk_jobs_upload FOREIGN KEY (upload) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_jobs_approved_candidates FOREIGN KEY (approved_candidates) REFERENCES uploads(id) ON DELETE RESTRICT ON UPDATE RESTRICT
);


CREATE TABLE IF NOT EXISTS jobs_tags (
  job int  NOT NULL,
  tag int  NOT NULL,
  PRIMARY KEY (job,tag),
  CONSTRAINT fk_jobstags_job FOREIGN KEY (job) REFERENCES jobs (job),
  CONSTRAINT fk_jobstags_tag FOREIGN KEY (tag) REFERENCES tags (tag)
);
