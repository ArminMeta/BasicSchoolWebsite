<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "skola");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $target_dir = "uploads/"; 
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($_FILES["document"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if ($_FILES["document"]["size"] > 5000000) {
        echo "Fajl je prevelik.";
        $uploadOk = 0;
    }

    if (!in_array($fileType, ["pdf", "docx", "xlsx", "doc", "xls"])) {
        echo "Samo PDF, Word i Excel fajlovi su dozvoljeni.";
        $uploadOk = 0;
    }

    if (file_exists($target_file)) {
        echo "Fajl već postoji.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["document"]["tmp_name"], $target_file)) {
            $file_name = basename($_FILES["document"]["name"]);
            $file_path = $target_file;
            $sql = "INSERT INTO dokumenti (naziv, putanja) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $file_name, $file_path);
            $stmt->execute();
            echo "Dokument uspešno dodat.";
        } else {
            echo "Greška pri upload-u.";
        }
    }
}

if (isset($_POST['delete'])) {
    $doc_id = $_POST['doc_id'];

    $sql = "SELECT putanja FROM dokumenti WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doc_id);
    $stmt->execute();
    $stmt->bind_result($file_path);
    $stmt->fetch();
    $stmt->close();

    if ($file_path && file_exists($file_path)) {
        unlink($file_path);
    }

    $sql = "DELETE FROM dokumenti WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doc_id);
    $stmt->execute();

    echo "Dokument uspešno obrisan.";
}

$result = $conn->query("SELECT * FROM dokumenti ORDER BY id DESC");

$conn->close();
?>

<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj/Briši Dokument</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Upravljanje Dokumentima</h1>
        <nav>
            <ul>
                <li><a href="admin.php">Nazad na panel</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <form action="add_document.php" method="POST" enctype="multipart/form-data">
            <label for="document">Izaberite dokument za upload:</label>
            <input type="file" name="document" id="document" required>
            <button type="submit" name="submit">Dodaj Dokument</button>
        </form>

        <hr>

        <h2>Lista dokumenata</h2>
        <ul>
            <?php while ($row = $result->fetch_assoc()): ?>
                <li>
                    <a href="<?php echo $row['putanja']; ?>" target="_blank"><?php echo $row['naziv']; ?></a>
                    <form action="add_document.php" method="POST" style="display:inline;">
                        <input type="hidden" name="doc_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="delete">Obriši</button>
                    </form>
                </li>
            <?php endwhile; ?>
        </ul>
    </main>
</body>
</html>
