<?php
/**
 * reserved.php
 * Shows the books reserved by the logged-in user (5 per page) and lets the
 * user remove a reservation.
 */
$title = 'My Reservations';
include 'header.php';

// ---- Handle "Remove" button (POST) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = $_POST['isbn'] ?? '';

    db()->beginTransaction();

    // The AND Username = ? stops a user deleting someone else's reservation
    $stmt = db()->prepare('DELETE FROM Reservations WHERE ISBN = ? AND Username = ?');
    $stmt->execute([$isbn, $_SESSION['user']]);

    // Only if a reservation was really removed, make the book available again
    if ($stmt->rowCount() > 0) {
        db()->prepare("UPDATE Books SET Reserved = 'N' WHERE ISBN = ?")->execute([$isbn]);
    }
    db()->commit();

    header('Location: reserved.php?removed=1');   // redirect avoids re-submit on refresh
    exit;
}

// ---- Pagination setup ----
$page = max(1, (int) ($_GET['page'] ?? 1));

$stmt = db()->prepare('SELECT COUNT(*) FROM Reservations WHERE Username = ?');
$stmt->execute([$_SESSION['user']]);
$total  = (int) $stmt->fetchColumn();
$pages  = max(1, (int) ceil($total / PAGE_SIZE));
$page   = min($page, $pages);
$offset = ($page - 1) * PAGE_SIZE;

// ---- Fetch this user's reservations for the current page ----
$sql = 'SELECT b.ISBN, b.BookTitle, b.Author, r.ReservedDate
        FROM Reservations r
        JOIN Books b ON b.ISBN = r.ISBN
        WHERE r.Username = ?
        ORDER BY r.ReservedDate DESC
        LIMIT ' . PAGE_SIZE . ' OFFSET ' . $offset;
$stmt = db()->prepare($sql);
$stmt->execute([$_SESSION['user']]);
$rows = $stmt->fetchAll();
?>
<h1>My reservations</h1>

<?php if (isset($_GET['removed'])): ?>
    <p class="alert ok">Reservation removed.</p>
<?php endif; ?>

<?php if (!$rows): ?>
    <p class="alert err">You have no reserved books. <a href="search.php">Find one</a>.</p>
<?php else: ?>

    <div class="tablewrap">
        <table>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Reserved on</th>
                <th></th>
            </tr>

            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['BookTitle']) ?></td>
                    <td><?= e($row['Author']) ?></td>
                    <td><?= e($row['ReservedDate']) ?></td>
                    <td>
                        <!-- confirm() asks before removing -->
                        <form method="post" onsubmit="return confirm('Remove this reservation?')">
                            <input type="hidden" name="isbn" value="<?= e($row['ISBN']) ?>">
                            <button class="btn sm danger">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Pagination links -->
    <div class="pager">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a class="<?= $i == $page ? 'cur' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>

<?php endif; ?>
<?php include 'footer.php'; ?>
