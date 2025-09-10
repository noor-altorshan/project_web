<?php
include 'db.php'; 


$query = "SELECT * FROM articles ORDER BY created_at DESC";
$stmt = $pdo->query($query);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic News Website</title>
    <link rel="stylesheet" href="styles.css">


    <script defer src="scripts.js"></script>
</head>
<body>
    <header>
        <div class="container">
            <h1>Dynamic News Website</h1>
            <nav>
                <ul class="nav-menu">
                    <li><a href="#politics">Politics</a></li>
                    <li><a href="#art">Art</a></li>
                    <li><a href="#sports">Sports</a></li>
                    <li><a href="#education">Education</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="search-filter">
        <div class="container">
            <input type="text" id="search-bar" placeholder="Search news...">
            <select id="category-filter">
                <option value="all">All Categories</option>
                <option value="politics">Politics</option>
                <option value="art">Art</option>
                <option value="sports">Sports</option>
                <option value="education">Education</option>
            </select>
        </div>
    </section>

    <main>
        <div class="container">
            <div id="news-container">
                <?php foreach ($articles as $article): ?>
                    <div class="news-article" data-category="<?php echo $article['category']; ?>">
                        <img src="<?php echo $article['image']; ?>" alt="<?php echo $article['title']; ?>" class="news-image">
                        <h2><?php echo $article['title']; ?></h2>
                        <p><?php echo $article['description']; ?></p>
                        <a href="article.php?id=<?php echo $article['id']; ?>" class="read-more">Read More</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Dynamic News Website. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

