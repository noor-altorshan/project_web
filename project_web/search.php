<?php
include 'db.php';


$searchTerm = '';
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
}


$query = "SELECT * FROM articles WHERE title LIKE ? ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute(["%$searchTerm%"]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Search Results for "<?php echo htmlspecialchars($searchTerm); ?>"</h1>
    </header>

    <main>
        <div class="container">
            <div class="news-container">
                <?php foreach ($articles as $article): ?>
                    <div class="news-article">
                        <img src="<?php echo $article['image']; ?>" alt="<?php echo $article['title']; ?>">
                        <h2><?php echo $article['title']; ?></h2>
                        <p><?php echo $article['description']; ?></p>
                        <a href="article.php?id=<?php echo $article['id']; ?>" class="read-more">Read More</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Dynamic News Website. All rights reserved.</p>
    </footer>
</body>
</html>
