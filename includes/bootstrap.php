<?php
/**
 * Every page loads this one file.
 */
require __DIR__ . '/../config/config.php';
session_start();
foreach (['db', 'functions', 'auth', 'layout', 'progress'] as $f) require __DIR__ . "/$f.php";
