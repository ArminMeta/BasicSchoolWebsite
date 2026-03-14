<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header>
        <h1>Administrativni Panel</h1>
        <nav>
            <ul>
                <li><a href="add_news.php">Dodaj vijest</a></li>
                <li><a href="add_document.php">Dodaj dokument</a></li>
                <li><a href="logout.php">Odjavi se</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Dobrodošli u administrativni panel!</h2>
        <p>Odavde možete upravljati vijestima i dokumentima na školskom sajtu.</p>
    </main>
</body>
</html>
