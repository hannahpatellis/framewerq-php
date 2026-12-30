CREATE TABLE "registry" (
  "id" int NOT NULL AUTO_INCREMENT,
  "created_at" timestamp not null default CURRENT_TIMESTAMP,
  "updated_at" timestamp not null default CURRENT_TIMESTAMP,
  "name" varchar(1000) NOT NULL,
  "value" varchar(1000) NOT NULL,
  PRIMARY KEY ("id")
);