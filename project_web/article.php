<?php
include 'db.php'; 

// الحصول على معرف المقال من الرابط
if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // تحويل القيمة إلى عدد صحيح

    $query = "SELECT * FROM articles WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    die("Article not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $article['title']; ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $article['title']; ?></h1>
        <img src="<?php echo $article['image']; ?>" alt="<?php echo $article['title']; ?>" class="news-image">
        <p><?php echo $article['description']; ?></p>
        <a href="index.php" class="back-link">Back to Articles</a>
    </div>
</body>
</html>





