<?php
/**
 * reserve.php
 * Processes a reservation (no HTML output). Receives an ISBN by POST,
 * marks the book as reserved, inserts it into Reservations with today's date, then redirects back to
 * search.php with a success or error message.
 */
require_once 'config.php';
session_start();

// Must be logged in
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: search.php');
    exit;
}

$isbn    = $_POST['isbn'] ?? '';
$success = 0;

try {
    db()->beginTransaction();

    // Flag the book as reserved ONLY if it is currently available ('N').
    // If another user got there first, no row is changed.
    $stmt = db()->prepare("UPDATE Books SET Reserved = 'Y' WHERE ISBN = ? AND Reserved = 'N'");
    $stmt->execute([$isbn]);

    if ($stmt->rowCount() === 0) {
        db()->rollBack();
        $message = 'Sorry, that book is not available to reserve.';
    } else {
        // Record who reserved it and today's date
        $insert = db()->prepare('INSERT INTO Reservations VALUES (?, ?, CURDATE())');
        $insert->execute([$isbn, $_SESSION['user']]);
        db()->commit();

        $success = 1;
        $message = 'Book reserved successfully.';
    }
} catch (PDOException $ex) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    $message = 'Sorry, the reservation could not be made.';
}

header('Location: search.php?ok=' . $success . '&msg=' . urlencode($message));
exit;
