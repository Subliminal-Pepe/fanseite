<?php
// --- Database connection ---
$host = "localhost";
$dbname = "testdb";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}

// --- Handle search ---
$searchTerm = "";
$results = [];

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["q"])) {
    $searchTerm = trim($_GET["q"]);

    if ($searchTerm !== "") {
        // Prepared statement to prevent SQL injection
        $stmt = $pdo->prepare("SELECT id, name, description FROM products WHERE name LIKE :term");
        $stmt->execute(["term" => "%" . $searchTerm . "%"]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<?php
$titel = "Home";
include "header.php";
?>

<h1>Search Products</h1>

<!-- Search Form -->
<form method="get" class="search-box">
    <input type="text" name="q" placeholder="Enter product name" value="<?= htmlspecialchars($searchTerm) ?>">
    <button type="submit">Search</button>
</form>

<!-- Search Results -->
<?php if ($searchTerm !== ""): ?>
    <h2>Results for "<?= htmlspecialchars($searchTerm) ?>"</h2>
    <?php if (count($results) > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
            </tr>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row["id"]) ?></td>
                    <td><?= htmlspecialchars($row["name"]) ?></td>
                    <td><?= htmlspecialchars($row["description"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No results found.</p>
    <?php endif; ?>
<?php endif; ?>

</body>
<?php include "footer.php"; ?>