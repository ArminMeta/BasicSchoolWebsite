<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Websajt Škole</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <header>
        <div class="container">
            
            <h1>Druga gimnazija Sarajevo</h1>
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
        <section id="intro" class="container">
            <h2> Dobrodošli na zvanični sajt Druga gimnazija Sarajevo! </h2>
            <p>Druga gimnazija Sarajevo je obrazovna institucija koja se ponosi bogatom tradicijom i posvećenostima visokim obrazovnim standardima. Smještena u srcu glavnog grada, naša škola nudi učenicima širok spektar obrazovnih programa koji omogućavaju razvoj kritičkog mišljenja, kreativnosti i stručnosti.
            Kroz naš kurikulum, učenici se pripremaju za daljnje obrazovanje na univerzitetima, ali i za uspješan ulazak na tržište rada. Pored toga, Druga gimnazija Sarajevo se ističe i svojim angažmanom u vanškolskoj aktivnosti, organizovanju kulturnih i sportskih događanja, te razvijanju liderstva i zajedništva među našim učenicima.
            Naš tim nastavnika i osoblja posvećen je individualnom pristupu svakom učeniku, pružajući im podršku i motivaciju na putu ka akademskom i ličnom uspjehu. Druga gimnazija Sarajevo je mjesto gdje se tradicija susreće s modernim obrazovnim metodama, stvarajući temelje za budućnost svih naših učenika.
        </section>

        <section id="news" class="container">
            <h2>Najnovije vijesti</h2>
            <div id="news-container">
                <?php
                $conn = new mysqli("localhost", "root", "", "skola");

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $sql = "SELECT * FROM vijesti ORDER BY datum DESC LIMIT 3";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<div class='news-item'>";
                        echo "<h3>" . $row["naslov"] . "</h3>";
                        echo "<p>" . substr($row["sadrzaj"], 0, 150) . "...</p>";
                        echo "<a href='vijesti.php?id=" . $row["id"] . "' class='btn'>Pročitaj više</a>";
                        echo "</div>";
                    }
                } else {
                    echo "Nema vijesti za prikazivanje.";
                }

                $conn->close();
                ?>
            </div>
            <a href="vijesti.php" class="btn">Pogledaj sve vijesti</a>
        </section>

        
    </main>
    <footer>
            <p>© 2025 Druga gimnazija Sarajevo</p>
    </footer>
    <script src="script.js"></script>

</body>
</html>
