CREATE TABLE subscribers (
    subscriber serial4 NOT NULL,
    mail varchar(255) NOT NULL,
    CONSTRAINT subscribers_pk PRIMARY KEY (subscriber),
    CONSTRAINT subscribers_unique UNIQUE (mail)
);
CREATE TABLE subscriptions (
    "subscription" serial4 NOT NULL,
    subscriber int4 NOT NULL,
    page int4 NOT NULL,
    lang int4 NOT NULL,
    created timestamp NOT NULL,
    confirmed timestamp NULL,
    unsubscribed timestamp NULL,
    CONSTRAINT subscriptions_pk PRIMARY KEY ("subscription"),
    CONSTRAINT subscriptions_tree_data_pub_fk FOREIGN KEY (page,lang) REFERENCES tree_data_pub(id,lang)
);
ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_subscribers_fk FOREIGN KEY (subscriber) REFERENCES subscribers(subscriber) ON DELETE RESTRICT ON UPDATE RESTRICT;
