-- SQLite test schema (local testing only — Hostinger par MySQL database.sql use karein)
CREATE TABLE IF NOT EXISTS settings (
  skey TEXT PRIMARY KEY,
  svalue TEXT
);
CREATE TABLE IF NOT EXISTS admin_users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  name TEXT DEFAULT '',
  email TEXT DEFAULT '',
  created_at TEXT DEFAULT ''
);
CREATE TABLE IF NOT EXISTS destinations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  country TEXT DEFAULT 'PH',
  image TEXT DEFAULT '',
  blurb TEXT DEFAULT '',
  tags TEXT DEFAULT '',
  sort_order INTEGER DEFAULT 0,
  status INTEGER DEFAULT 1,
  created_at TEXT DEFAULT ''
);
CREATE TABLE IF NOT EXISTS tours (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  nights TEXT DEFAULT '',
  segment TEXT DEFAULT '',
  direction TEXT DEFAULT 'India → Philippines',
  best_for TEXT DEFAULT '',
  entry_req TEXT DEFAULT '',
  price_inr INTEGER DEFAULT 0,
  image TEXT DEFAULT '',
  tagline TEXT DEFAULT '',
  highlights TEXT DEFAULT '',
  days TEXT DEFAULT '[]',
  ops_notes TEXT DEFAULT '',
  sort_order INTEGER DEFAULT 0,
  status INTEGER DEFAULT 1,
  featured INTEGER DEFAULT 0,
  created_at TEXT DEFAULT ''
);
CREATE TABLE IF NOT EXISTS bulletin (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  kicker TEXT DEFAULT '',
  title TEXT NOT NULL,
  status_label TEXT DEFAULT '',
  status_tone TEXT DEFAULT 'live',
  facts TEXT DEFAULT '',
  source TEXT DEFAULT '',
  verified TEXT DEFAULT '',
  sort_order INTEGER DEFAULT 0,
  status INTEGER DEFAULT 1,
  created_at TEXT DEFAULT ''
);
CREATE TABLE IF NOT EXISTS services (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  icon TEXT DEFAULT 'passport',
  title TEXT NOT NULL,
  body TEXT DEFAULT '',
  points TEXT DEFAULT '',
  sort_order INTEGER DEFAULT 0,
  status INTEGER DEFAULT 1
);
CREATE TABLE IF NOT EXISTS faqs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  question TEXT NOT NULL,
  answer TEXT DEFAULT '',
  sort_order INTEGER DEFAULT 0,
  status INTEGER DEFAULT 1
);
CREATE TABLE IF NOT EXISTS enquiries (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL,
  phone TEXT DEFAULT '',
  origin_city TEXT DEFAULT '',
  destination TEXT DEFAULT '',
  travel_month TEXT DEFAULT '',
  travelers INTEGER DEFAULT NULL,
  trip_type TEXT DEFAULT 'LEISURE',
  message TEXT DEFAULT '',
  status TEXT DEFAULT 'new',
  created_at TEXT DEFAULT ''
);
/* FULL SITE translation: baked hi/tl translations for DB content */
CREATE TABLE IF NOT EXISTS content_translations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  skey TEXT NOT NULL,
  lang TEXT NOT NULL,
  value TEXT NOT NULL,
  updated_at TEXT DEFAULT '',
  UNIQUE (skey, lang)
);
