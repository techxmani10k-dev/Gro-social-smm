const sqlite3 = require('sqlite3').verbose();
const db = new sqlite3.Database('./smm_panel.db');

db.serialize(() => {
    // Users Table
    db.run(`CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT,
        balance REAL DEFAULT 0.00
    )`);

    // API Providers Table (Wholesalers you buy from)
    db.run(`CREATE TABLE IF NOT EXISTS providers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT,
        api_url TEXT,
        api_key TEXT
    )`);

    // Services Table
    db.run(`CREATE TABLE IF NOT EXISTS services (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT,
        category TEXT,
        price_per_k REAL,
        min_quantity INTEGER,
        max_quantity INTEGER,
        provider_id INTEGER,
        provider_service_id INTEGER,
        FOREIGN KEY(provider_id) REFERENCES providers(id)
    )`);

    // Orders Table
    db.run(`CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        service_id INTEGER,
        link TEXT,
        quantity INTEGER,
        charge REAL,
        status TEXT DEFAULT 'Pending',
        provider_order_id INTEGER,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(user_id) REFERENCES users(id),
        FOREIGN KEY(service_id) REFERENCES services(id)
    )`);
});

module.exports = db;

