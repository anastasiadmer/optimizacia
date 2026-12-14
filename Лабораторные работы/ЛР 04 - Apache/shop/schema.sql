PRAGMA foreign_keys=ON;
CREATE TABLE IF NOT EXISTS categories(id INTEGER PRIMARY KEY, name TEXT NOT NULL, slug TEXT NOT NULL UNIQUE);
CREATE TABLE IF NOT EXISTS products(id INTEGER PRIMARY KEY, category_id INTEGER NOT NULL REFERENCES categories(id), name TEXT NOT NULL, slug TEXT NOT NULL UNIQUE, price REAL NOT NULL CHECK(price>0), description TEXT NOT NULL DEFAULT '');
INSERT OR IGNORE INTO categories(id,name,slug) VALUES(1,'Книги','books'),(2,'Канцелярия','stationery');
INSERT OR IGNORE INTO products(id,category_id,name,slug,price,description) VALUES(1,1,'Сборник рассказов','stories',850,'Литературный сборник'),(2,2,'Блокнот','notebook',390,'Блокнот для заметок');
