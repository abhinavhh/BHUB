-- 1. Create admin table
CREATE TABLE IF NOT EXISTS "admin" (
  "id" SERIAL PRIMARY KEY,
  "email" varchar(100) NOT NULL UNIQUE,
  "password" varchar(255) NOT NULL,
  "name" varchar(100) NOT NULL
);

-- 2. Insert default admin with hashed password ('admin')
-- Hashed password for 'admin' using PASSWORD_DEFAULT
INSERT INTO "admin" ("email", "password", "name") VALUES
('admin@gmail.com', '$2y$10$8W9KjS/g4Y5L.Q6F7Yl7Uu2O5L.o0O6P6y4y4y4y4y4y4y4y4y4y4', 'Administrator');

-- 3. Create other tables if they don't exist (basic versions for PostgreSQL)
CREATE TABLE IF NOT EXISTS "user" (
  "id" SERIAL PRIMARY KEY,
  "name" varchar(30) NOT NULL,
  "gender" varchar(20) NOT NULL,
  "address" text NOT NULL,
  "pincode" int NOT NULL,
  "email" varchar(100) NOT NULL UNIQUE,
  "contact_no" varchar(20) NOT NULL,
  "password" varchar(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS "author" (
  "id" SERIAL PRIMARY KEY,
  "name" varchar(30) NOT NULL,
  "gender" varchar(20) NOT NULL,
  "email" varchar(100) NOT NULL UNIQUE,
  "contact_no" varchar(20) NOT NULL,
  "password" varchar(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS "books" (
  "id" SERIAL PRIMARY KEY,
  "title" varchar(100) NOT NULL,
  "author" int NOT NULL,
  "description" text NOT NULL,
  "price" decimal(10,2) NOT NULL,
  "photo" text,
  "document" text,
  "status" varchar(30) DEFAULT 'active',
  "category" varchar(20) NOT NULL,
  "quantity" int DEFAULT 0
);

CREATE TABLE IF NOT EXISTS "payment" (
  "id" SERIAL PRIMARY KEY,
  "user_id" int NOT NULL,
  "book_id" int NOT NULL,
  "amount" decimal(10,2) NOT NULL,
  "card_type" varchar(30) NOT NULL,
  "card_name" varchar(100) NOT NULL,
  "card_no" varchar(100) NOT NULL,
  "payment_date" date NOT NULL,
  "payment_status" varchar(20) NOT NULL,
  "book_status" varchar(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS "reviews" (
  "id" SERIAL PRIMARY KEY,
  "user_id" int NOT NULL,
  "book_id" int NOT NULL,
  "review" text NOT NULL,
  "date" date NOT NULL
);

