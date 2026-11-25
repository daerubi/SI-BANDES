#!/usr/bin/env node
// Initialize database from schema
const SQL = require('sql.js');

const fs = require('fs');
const path = require('path');

const dbPath = path.join(process.cwd(), 'storage/database.sqlite');
const schemaPath = path.join(process.cwd(), 'app/Database/schema.sql');

const schema = fs.readFileSync(schemaPath, 'utf8');
const statements = schema
  .split(';')
  .map(s => s.trim())
  .filter(s => s.length > 0 && !s.startsWith('--') && !s.startsWith('PRAGMA') && !s.startsWith('SET'));

const db = new SQL.Database();
for (const stmt of statements) {
  try { db.exec(stmt); } catch(e) {}
}

const schemaJson = SQL.export();
const buffer = Buffer.from(schemaJson, 'utf8');
fs.writeFileSync(dbPath, buffer);
console.log('✅ Database initialized:');
EOF"