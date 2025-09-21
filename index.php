<?php declare(strict_types=1);
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>PHP app</title>
</head>
<body>
<div id="container">
    <div id="content">
        <?php
        include 'author.php';
        if (!empty($_SESSION['username'])) {
            $username = htmlspecialchars($_SESSION['username']);
            echo "<p>Привет, $username!</p>" . PHP_EOL;
            echo '<p><a href="exit.php">Выйти</a></p>   ' . PHP_EOL;
        } else {
            include 'form.html';
            echo PHP_EOL;
        }
        ?>
    </div>
</div>

</body>
</html>