<?php
include('db.php'); 

$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM dokumenti WHERE naziv LIKE ? ORDER BY datum DESC";
$stmt = $conn->prepare($sql);
$searchParam = "%".$searchQuery."%";
$stmt->bind_param("s", $searchParam);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumenti - Druga Gimnazija Sarajevo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Druga Gimnazija Sarajevo</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Početna</a></li>
                    <li><a href="nastava.html">Nastava</a></li>
                    <li><a href="dokumenti.php">Dokumenti</a></li>
                    <li><a href="kontakt.html">Kontakt</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="documents">
            <h2>Dokumenti</h2>

            <form method="GET" action="dokumenti.php">
                <input type="text" name="search" placeholder="Pretraži dokumente" value="<?php echo htmlspecialchars($searchQuery); ?>">
                <button type="submit">Pretraži</button>
            </form>

            <div class="document-cards">
                <?php

                if ($result->num_rows > 0) {

                    while($row = $result->fetch_assoc()) {
                        echo "<div class='document-card'>";
                        echo "<h3>" . $row["naziv"] . "</h3>";
                        echo "<a href='" . $row["putanja"] . "' target='_blank' class='download-button'>Preuzmi</a>";
                        echo "<small>Datum: " . $row["datum"] . "</small>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>Nema dokumenata za prikazivanje.</p>";
                }
                ?>
            </div>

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
