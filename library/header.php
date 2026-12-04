<?php
/**
 * header.php
 * Common header included at the top of every page.
 * Starts the session, enforces login on protected pages and prints the nav bar.
 *
 * Pages set these variables BEFORE including this file:
 *   $title  - page title shown in the browser tab
 *   $public - true for pages that don't require login (login, register)
 */
require_once 'config.php';
session_start();

$public = $public ?? false;

// Protected page + not logged in -> send to login
if (!$public && empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Home') ?> | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="search.php">📚 <?= SITE_NAME ?></a>

            <nav>
                <?php if (!empty($_SESSION['user'])): ?>
                    <!-- Links for logged-in users -->
                    <a href="search.php">Search</a>
                    <a href="reserved.php">My Reservations</a>
                    <span class="who"><?= e($_SESSION['user']) ?></span>
                    <a href="logout.php">Log out</a>
                <?php else: ?>
                    <!-- Links for visitors -->
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="wrap">
