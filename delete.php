<?php

$numero = $_GET['numero'] ?? '';

$tiedosto = fopen("hahmot.csv", "r");

// Ohitetaan otsikkorivi
$otsikko = fgetcsv($tiedosto, 1000, ",", '"', "");

$hahmot = [];
$riviNumero = 0;

// Luetaan hahmot
while (($rivi = fgetcsv($tiedosto, 1000, ",", '"', "")) !== false) {

    // Lisätään kaikki muut paitsi poistettava hahmo
    if ($riviNumero != $numero) {
        $hahmot[] = $rivi;
    }

    $riviNumero++;
}

fclose($tiedosto);

// Tallennetaan jäljelle jääneet hahmot
$tiedosto = fopen("hahmot.csv", "w");

fputcsv($tiedosto, $otsikko, ",", '"', "");

foreach ($hahmot as $hahmo) {
    fputcsv($tiedosto, $hahmo, ",", '"', "");
}

fclose($tiedosto);

header("Location: index.php");
exit;

?>
