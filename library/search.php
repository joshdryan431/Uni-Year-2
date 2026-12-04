<?php
/**
 * search.php
 * Searches books by title and/or author (partial match) and/or category.
 * Results are paginated (PAGE_SIZE per page). Each available book has a
 * Reserve button that posts to reserve.php; reserved books show a tag instead.
 */
$title = 'Search Books';
include 'header.php';

// ---- Read search inputs ----
$titleQ   = trim($_GET['title'] ?? '');
$authorQ  = trim($_GET['author'] ?? '');
$category = trim($_GET['cat'] ?? '');   // category code, e.g. '004'
$page     = max(1, (int) ($_GET['page'] ?? 1));

// Categories for the dropdown come from the database
$categories = db()->query('SELECT * FROM Categories ORDER BY CategoryDescription')->fetchAll();

// ---- Build the WHERE clause dynamically (parameters are bound, so it's injection-safe) ----
$where  = ' WHERE 1=1';
$params = [];

if ($titleQ !== '') {
    $where .= ' AND b.BookTitle LIKE ?';
    $params[] = "%$titleQ%";
}

if ($authorQ !== '') {
    $where .= ' AND b.Author LIKE ?';
    $params[] = "%$authorQ%";
}

if ($category !== '') {
    $where .= ' AND b.Category = ?';
    $params[] = $category;
}

// Books.Reserved is 'Y' when the book is reserved, 'N' when it is available
$from = ' FROM Books b
          JOIN Categories c ON c.CategoryID = b.Category';

// ---- Count total results so we know how many pages there are ----
$stmt = db()->prepare('SELECT COUNT(*)' . $from . $where);
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$pages = max(1, (int) ceil($total / PAGE_SIZE));
$page  = min($page, $pages);               // stop the page going past the last one
$offset = ($page - 1) * PAGE_SIZE;

// ---- Fetch only the rows for the current page ----
$sql = 'SELECT b.*, c.CategoryDescription'
     . $from . $where
     . ' ORDER BY b.BookTitle LIMIT ' . PAGE_SIZE . ' OFFSET ' . $offset;
$stmt = db()->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

// Message passed back from reserve.php (success or failure)
$message   = $_GET['msg'] ?? '';
$isSuccess = !empty($_GET['ok']);
?>
<h1>Search books</h1>

<?php if ($message): ?>
    <p class="alert <?= $isSuccess ? 'ok' : 'err' ?>"><?= e($message) ?></p>
<?php endif; ?>

<!-- Search form -->
<form method="get" class="card searchbar">
    <input name="title" placeholder="Title (partial ok)" value="<?= e($titleQ) ?>">
    <input name="author" placeholder="Author (partial ok)" value="<?= e($authorQ) ?>">

    <select name="cat">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['CategoryID'] ?>" <?= $category === $c['CategoryID'] ? 'selected' : '' ?>>
                <?= e($c['CategoryDescription']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button class="btn">Search</button>
</form>

<p class="muted"><?= $total ?> result(s)</p>

<?php if (!$books): ?>
    <p class="alert err">No books found.</p>
<?php else: ?>

    <!-- Results table -->
    <div class="tablewrap">
        <table>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Year</th>
                <th>Status</th>
            </tr>

            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= e($book['BookTitle']) ?></td>
                    <td><?= e($book['Author']) ?></td>
                    <td><?= e($book['CategoryDescription']) ?></td>
                    <td><?= e($book['Year']) ?></td>
                    <td>
                        <?php if ($book['Reserved'] === 'Y'): ?>
                            <!-- Already reserved: no button allowed -->
                            <span class="tag red">Reserved</span>
                        <?php else: ?>
                            <form method="post" action="reserve.php">
                                <input type="hidden" name="isbn" value="<?= e($book['ISBN']) ?>">
                                <button class="btn sm">Reserve</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Pagination links (search terms are kept in the URL) -->
    <div class="pager">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a class="<?= $i == $page ? 'cur' : '' ?>"
               href="?<?= http_build_query(['title' => $titleQ, 'author' => $authorQ, 'cat' => $category, 'page' => $i]) ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

<?php endif; ?>
<?php include 'footer.php'; ?>
