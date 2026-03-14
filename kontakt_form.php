<?php
$servername = "localhost";
$username = "root"; // Promijeni ako koristiš drugo korisničko ime
$password = ""; // Promijeni ako koristiš lozinku
$dbname = "skola"; // Promijeni na naziv tvoje baze podataka

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Neuspjela konekcija: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO kontakti (ime, email, poruka) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Greška: " . $conn->error;
    }
}

$conn->close();
?>