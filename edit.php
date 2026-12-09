
<?php

$numero = $_GET['numero'] ?? '';

$tiedosto = fopen("hahmot.csv", "r");

// Ohitetaan otsikkorivi
$otsikko = fgetcsv($tiedosto, 1000, ",", '"', "");

$hahmot = [];
$riviNumero = 0;

// Luetaan kaikki hahmot
while (($rivi = fgetcsv($tiedosto, 1000, ",", '"', "")) !== false) {

    $hahmot[] = $rivi;

    if ($riviNumero == $numero) {
        $nimi = $rivi[0];
        $rotu = $rivi[1];
        $ammatti = $rivi[2];
        $level = $rivi[3];
        $world = $rivi[4];
    }

    $riviNumero++;
}

fclose($tiedosto);

// Tallennetaan muutokset
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nimi = trim($_POST['nimi'] ?? '');
    $rotu = trim($_POST['rotu'] ?? '');
    $ammatti = trim($_POST['ammatti'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $world = trim($_POST['world'] ?? '');

    if ($nimi != '' && $rotu != '' && $ammatti != '' && $level != '' && $world != '') {

        $hahmot[$numero] = [$nimi, $rotu, $ammatti, $level, $world];

        $tiedosto = fopen("hahmot.csv", "w");

        fputcsv($tiedosto, $otsikko, ",", '"', "");

        foreach ($hahmot as $hahmo) {
            fputcsv($tiedosto, $hahmo, ",", '"', "");
        }

        fclose($tiedosto);

        header("Location: index.php");
        exit;

    } else {
        $virhe = "Täytä kaikki kentät!";
    }
}

$otsikko = "Muokkaa hahmoa";

require 'head.php';
require 'nav.php';

?>

<main>

    <h1>Muokkaa hahmoa</h1>

    <?php
    if (isset($virhe)) {
        echo $virhe;
    }
    ?>

    <form method="post">

        <p>
            <label>Nimi:
                <input type="text" name="nimi" value="<?php echo htmlspecialchars($nimi); ?>">
            </label>
        </p>

        <p>
            <label>Rotu:
                <input type="text" name="rotu" value="<?php echo htmlspecialchars($rotu); ?>">
            </label>
        </p>

        <p>
            <label>Ammatti:
                <input type="text" name="ammatti" value="<?php echo htmlspecialchars($ammatti); ?>">
            </label>
        </p>

        <p>
            <label>Taso:
                <input type="number" name="level" value="<?php echo htmlspecialchars($level); ?>">
            </label>
        </p>

        <p>
            <label>Maailma:
                <input type="text" name="world" value="<?php echo htmlspecialchars($world); ?>">
            </label>
        </p>

        <button type="submit">Tallenna muutokset</button>

    </form>

    <p><a href="index.php">Takaisin etusivulle</a></p>

</main>

<?php require 'footer.php'; ?>
