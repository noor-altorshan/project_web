<?php
$host = 'localhost'; 
$db_name = 'news_website'; // اسم قاعدة البيانات
$username = 'root'; // اسم المستخدم (عادةً root)
$password = '';

try {
    // الاتصال بقاعدة البيانات باستخدام PDO
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    // تعيين وضعية الأخطاء
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
