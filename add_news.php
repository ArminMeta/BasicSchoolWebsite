<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $date = date('Y-m-d H:i:s');

    $conn = new mysqli("localhost", "root", "", "skola");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO vijesti (naslov, sadrzaj, datum) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $title, $content, $date);
    $stmt->execute();

    echo "Vijest je uspješno dodana!";
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj Vijest</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Dodaj Vijest</h1>
        <nav>
            <ul>
                <li><a href="admin.php">Nazad na panel</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <form method="POST">
            <label for="title">Naslov:</label>
            <input type="text" id="title" name="title" required>

            <label for="content">Sadržaj:</label>
            <textarea id="content" name="content" required></textarea>

            <button type="submit" name="submit">Dodaj Vijest</button>
        </form>
    </main>
</body>
</html>
