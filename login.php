<?php
session_start(); 

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "skola"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM korisnici WHERE korisnicko_ime = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user) {

        if (password_verify($password, $user['lozinka'])) {

            $_SESSION['admin'] = true;
            $_SESSION['username'] = $username;
            echo "Prijava uspješna! Dobrodošli, " . $username;
            header("Location: admin.php"); 
            exit();
        } else {
            echo "Pogrešna lozinka!";
        }
    } else {
        echo "Korisnik sa tim korisničkim imenom ne postoji!";
    }
}

$conn->close();
?>
