CREATE TABLE IF NOT EXISTS photos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  filename TEXT UNIQUE,
  thumb TEXT,
  webp TEXT,
  caption TEXT,
  exif_date TEXT,
  mod_time TEXT,
  tags TEXT,
  category TEXT,
  hash TEXT
);
