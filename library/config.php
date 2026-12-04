<?php
/**
 * config.php
 * Central configuration and shared helper functions.
 * Every setting lives here so nothing is hard-coded elsewhere.
 */

// ---- Database settings ----
const DB_HOST = 'localhost';
const DB_NAME = 'library';
const DB_USER = 'root';
const DB_PASS = '';

// ---- Site settings ----
const SITE_NAME = 'City Library';
const PAGE_SIZE = 5;       // Max rows per page in any list
const MOBILE_LEN = 10;     // Required mobile number length
const PASSWORD_LEN = 6;    // Required password length

/**
 * Returns a single shared PDO connection (created on first use).
 * Exceptions are enabled so database errors can be caught.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $ex) {
            // Show a friendly message instead of leaking connection details
            die('Database connection failed. Please check config.php.');
        }
    }

    return $pdo;
}

/**
 * Escapes text for safe output in HTML (prevents XSS).
 */
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
