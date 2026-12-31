<?php
/**
 * Settings: change the time zone, hourly rate or rest limit here.
 */
date_default_timezone_set('Asia/Colombo');
const RATE = 15;    // pay per worked hour, in dollars
const IDLE = 300;   // seconds without mouse/keyboard signal = rest (5 minutes)

// MySQL settings (these are the XAMPP defaults)
const DB_HOST = '127.0.0.1';
const DB_NAME = 'employee_tracker';
const DB_USER = 'root';
const DB_PASS = '';
