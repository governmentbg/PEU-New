ALTER TABLE galleries ADD videos jsonb NULL;
ALTER TABLE galleries ADD created timestamp NOT NULL;
ALTER TABLE galleries ADD updated timestamp NULL;