#!/usr/bin/env node
/**
 * SI-BANDES — Server Entry Point (Node.js + SQLite)
 * Sistem Informasi Bantuan Sosial Desa
 * Pure Fullstack — Tanpa Apache, Tanpa PHP
 */

require('dotenv').config();
const express = require('express');
const helmet = require('helmet');
const cors = require('cors');
const rateLimit = require('express-rate-limit');
const path = require('path');
const fs = require('fs');

const app = express();
const PORT = process.env.PORT || 8000;

// ── Security Middleware ────────────────────────────────────────
app.use(helmet());
app.use(cors({
  origin: process.env.CORS_ORIGINS === '*' ? '*' : process.env.CORS_ORIGINS.split(','),
  methods: ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
  allowedHeaders: ['Content-Type', 'Authorization'],
}));

// ── Rate Limiting ──────────────────────────────────────────────
app.use(rateLimit({
  windowMs: 15 * 60 * 1000, // 15 menit
  max: 100, // limit setiap IP
}));

// ── Body Parsing ───────────────────────────────────────────────
app.use(express.json({ limit: '10mb' }));
app.use(express.urlencoded({ extended: true, limit: '10mb' }));

// ── Database Setup ─────────────────────────────────────────────
let db;
try {
  const SQL = require('sql.js');
  // sql.js v2+ uses a promise-based API
  SQL.then(Module => {
    const dbPath = process.env.DB_DATABASE || path.join(__dirname, 'storage/database.sqlite');

    if (fs.existsSync(dbPath)) {
      const raw = fs.readFileSync(dbPath);
      db = new Module.Database(raw);
      console.log('✅ Database loaded from:', dbPath);
    } else {
      console.log('📁 No database file, creating in-memory...');
      db = new Module.Database();
    }

    // Apply pragmas for proper SQLite behavior
    db.exec('PRAGMA journal_mode = WAL');
    db.exec('PRAGMA foreign_keys = ON');

    // Try a simple query to verify DB is working
    try {
      db.exec('SELECT 1');
    } catch (e) {
      console.warn('⚠️ DB query warning:', e.message);
    }

    // Start the server after DB is initialized
    initServer();
  });
} catch (e) {
  console.warn('⚠️ Database init error, continuing without DB:', e.message);
  db = null;
}

// ── Database Auto-Reconnect ──────────────────────────────────────
let dbReconnectAttempts = 0;
const MAX_RECONNECT_ATTEMPTS = 5;

function attemptDbReconnect() {
  dbReconnectAttempts++;
  if (dbReconnectAttempts > MAX_RECONNECT_ATTEMPTS) {
    console.error('❌ Max reconnection attempts reached. Server shutting down.');
    process.exit(1);
    return;
  }

  console.log(`🔄 Attempting database reconnection #${dbReconnectAttempts}...`);
  SQL.then(Module => {
    const dbPath = process.env.DB_DATABASE || path.join(__dirname, 'storage/database.sqlite');

    if (fs.existsSync(dbPath)) {
      const raw = fs.readFileSync(dbPath);
      db = new Module.Database(raw);
      console.log('✅ Database reconnected:', dbPath);
      dbReconnectAttempts = 0;
    } else {
      console.warn('📁 Database file not found, retrying...');
      setTimeout(attemptDbReconnect, 5000);
    }
  });
}

// ── Initialize Server ──────────────────────────────────────────
function initServer() {
// API Routes
  app.get('/api/health', (req, res) => {
    try {
      if (!db) throw new Error('Database not initialized');
    } catch (e) {
      console.error('❌ Health check error:', e.message);
      res.status(500).json({ success: false, message: 'Internal server error' });
    }
  });

// ── Simple Contact Endpoint ──────────────────────────────────────
  app.post('/api/contact', (req, res) => {
  const { name, email, message } = req.body || {};
  if (!name || !message) {
    return res.status(400).json({ success: false, message: 'Name and message required' });
  }

  // Input sanitization
  const sanitizedName = name.replace(/[^a-zA-Z0-9\s]/g, '').trim();
  const sanitizedMessage = message.replace(/[^a-zA-Z0-9\s.,!?]/g, '').trim();

  console.log('📥 Contact from:', sanitizedName, '|', email || 'no email', '|', sanitizedMessage.substring(0, 50) + (sanitizedMessage.length > 50 ? '...' : ''));

  res.json({ success: true, message: 'Contact received, will be answered shortly' });
});

// ── SPA Catch-all — Serve frontend ─────────────────────────────
app.get('*', (req, res) => {
  res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

// ── Error Handler ──────────────────────────────────────────────
app.use((err, req, res, next) => {
  console.error('❌ Server Error:', err.message);
  res.status(500).json({ success: false, message: 'Internal server error' });
});

// ── Start Server ───────────────────────────────────────────────
app.listen(PORT, () => {
  console.log(`════════════════════════════════════════════════════════════════`);
  console.log(`  SI-BANDES v${process.env.APP_VERSION || '2.0.0'}`);
  console.log(`  Sistem Informasi Bantuan Sosial Desa`);
  console.log(`  Mode: ${process.env.APP_ENV || 'production'}`);
  console.log(`  Server: http://localhost:${PORT}`);
  console.log(`  Database: ${process.env.DB_DATABASE || 'storage/database.sqlite'}`);
  console.log(`════════════════════════════════════════════════════════════════`);
});}
