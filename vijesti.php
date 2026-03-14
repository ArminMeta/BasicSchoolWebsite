<?php
include('db.php');  


$sql = "SELECT * FROM vijesti ORDER BY datum DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vijesti - Druga Gimnazija Sarajevo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Druga Gimnazija Sarajevo</h1>
            <nav>
                <ul>
                <li>
                    <li><a href="index.php">Početna</a></li>
                    <li><a href="o_skoli.html">O školi</a></li>
                    <li><a href="nastava.html">Nastava</a></li>
                    <li><a href="vijesti.php">Vijesti</a></li>
                    <li><a href="dokumenti.php">Dokumenti</a></li>
                    <li><a href="kontakt.html">Kontakt</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="news">

            <?php
            
            if ($result->num_rows > 0) {
                
                while($row = $result->fetch_assoc()) {
                    echo "<div class='news-item'>";
                    echo "<h3>" . $row["naslov"] . "</h3>";
                    echo "<p>" . $row["sadrzaj"] . "</p>";
                    echo "<small>Datum: " . $row["datum"] . "</small>";
                    echo "</div>";
                }
            } else {
                echo "<p>Nema vijesti za prikazivanje.</p>";
            }
            ?>

        </section>
    </main>

    <footer>
        <p>&copy; 2025 Druga Gimnazija Sarajevo</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>

<?php
$conn->close();  
?>
