CREATE TABLE polls (
    poll serial4 NOT NULL,
    lang int4 NOT NULL,
    title varchar(1000) NOT NULL,
    description varchar(1000) NOT NULL,
    info_text text NULL,
    success_text text NOT NULL,
    results int2 DEFAULT 0 NOT NULL,
    show_title int2 DEFAULT 0 NOT NULL,
    hidden int2 DEFAULT 0 NOT NULL,
    visible_beg timestamp NOT NULL,
    visible_end timestamp NULL,
    created timestamp NOT NULL,
    updated timestamp NULL,
    CONSTRAINT polls_pk PRIMARY KEY (poll),
    CONSTRAINT polls_languages_fk FOREIGN KEY (lang) REFERENCES languages(lang) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE poll_sections (
    section serial4 NOT NULL,
    poll int4 NULL,
    title varchar(1000) NOT NULL,
    description text NULL,
    show_title int2 DEFAULT 0 NOT NULL,
    CONSTRAINT poll_sections_pk PRIMARY KEY (section),
    CONSTRAINT poll_sections_polls_fk FOREIGN KEY (poll) REFERENCES polls(poll) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE poll_questions (
    question serial4 NOT NULL,
    section int4 NOT NULL,
    "type" int2 DEFAULT 1 NOT NULL,
    title varchar(1000) NOT NULL,
    multiple int2 DEFAULT 0 NULL,
    required int2 DEFAULT 0 NULL,
    comment varchar(1000) NULL,
    pos int2 DEFAULT 0 NOT NULL,
    CONSTRAINT poll_questions_pk PRIMARY KEY (question),
    CONSTRAINT poll_questions_poll_sections_fk FOREIGN KEY (section) REFERENCES poll_sections(section) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE poll_question_answers (
    answer serial4 NOT NULL,
    question int4 NOT NULL,
    title varchar(1000) NOT NULL,
    pos int2 DEFAULT 0 NOT NULL,
    CONSTRAINT poll_question_answers_pk PRIMARY KEY (answer),
    CONSTRAINT poll_question_answers_poll_questions_fk FOREIGN KEY (question) REFERENCES poll_questions(question) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE poll_answered (
    id serial4 NOT NULL,
    poll int4 NOT NULL,
    created timestamp NOT NULL,
    CONSTRAINT poll_answered_pk PRIMARY KEY (id),
    CONSTRAINT poll_answered_polls_fk FOREIGN KEY (poll) REFERENCES polls(poll) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE poll_questions_answered (
    id serial NOT NULL,
    ans int4 NOT NULL,
    question int4 NOT NULL,
    answer int4 NULL,
    "content" text NULL,
    CONSTRAINT poll_questions_answered_pk PRIMARY KEY (id),
    CONSTRAINT poll_questions_answered_poll_answered_fk FOREIGN KEY (ans) REFERENCES poll_answered(id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT poll_questions_answered_poll_questions_fk FOREIGN KEY (question) REFERENCES poll_questions(question) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT poll_questions_answered_poll_question_answers_fk FOREIGN KEY (answer) REFERENCES poll_question_answers(answer) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE poll_questions_answered_generalized (
    id serial4 NOT NULL,
    question int4 NOT NULL,
    answer varchar(255) NOT NULL,
    "result" int4 NOT NULL,
    CONSTRAINT poll_questions_answered_generalized_pk PRIMARY KEY (id),
    CONSTRAINT poll_questions_answered_generalized_poll_questions_fk FOREIGN KEY (question) REFERENCES poll_questions(question) ON DELETE RESTRICT ON UPDATE RESTRICT
);
CREATE TABLE poll_question_comments (
    id serial4 NOT NULL,
    ans int4 NOT NULL,
    question int4 NOT NULL,
    "comment" text NOT NULL,
    CONSTRAINT poll_questions_comment_pk PRIMARY KEY (id),
    CONSTRAINT poll_question_comments_poll_answered_fk FOREIGN KEY (ans) REFERENCES poll_answered(id) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT poll_questions_comment_poll_questions_fk FOREIGN KEY (question) REFERENCES poll_questions(question) ON DELETE RESTRICT ON UPDATE RESTRICT
);