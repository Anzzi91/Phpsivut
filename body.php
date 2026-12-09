<main>
    <h1><?php echo $otsikko; ?></h1>

    <p>Tervetuloa FFXIV-hahmojen hallintaan!</p>

    <h2>Hahmot</h2>

    <?php
    $tiedosto = fopen("hahmot.csv", "r");

    // Ohitetaan otsikkorivi
    $rivi = fgetcsv($tiedosto, 1000, ",", '"', "");

    // Aloitetaan taulukko
    echo "<table border='1'>";

    echo "<tr>";
    echo "<th>Nimi</th>";
    echo "<th>Rotu</th>";
    echo "<th>Ammatti</th>";
    echo "<th>Taso</th>";
    echo "<th>Maailma</th>";
    echo "<th>Toiminnot</th>";
    echo "</tr>";

    // Aloitetaan hahmojen numerointi
    $numero = 0;

    // Luetaan hahmot
    while (($rivi = fgetcsv($tiedosto, 1000, ",", '"', "")) !== false) {
        echo "<tr>";

        // Tulostetaan hahmon tiedot
        foreach ($rivi as $tieto) {
            echo "<td>" . htmlspecialchars($tieto) . "</td>";
        }

        // Muokkauslinkki oikeaan hahmoon
        echo "<td>";
        echo "<a href='edit.php?numero=$numero'>Muokkaa</a>";
        echo "<br>";
        echo "<a href='delete.php?numero=$numero' onclick='return confirm(\"Haluatko varmasti poistaa hahmon?\")'>Poista</a>";
        echo "</td>";

        echo "</tr>";

        // Siirrytään seuraavaan hahmoon
        $numero++;
    }

    echo "</table>";

    fclose($tiedosto);
    ?>
</main>
