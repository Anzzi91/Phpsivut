<?php

$nimi = '';
$rotu = '';
$ammatti = '';
$level = '';
$world = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nimi = trim($_POST['nimi'] ?? '');
    $rotu = trim($_POST['rotu'] ?? '');
    $ammatti = trim($_POST['ammatti'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $world = trim($_POST['world'] ?? '');

    if ($nimi != '' && $rotu != '' && $ammatti != '' && $level != '' && $world != '') {

        $tiedosto = fopen("hahmot.csv", "a");

        fputcsv($tiedosto, [$nimi, $rotu, $ammatti, $level, $world], ",", '"', "");

        fclose($tiedosto);

        header("Location: index.php");
        exit;

    } else {
        $virhe = "Täytä kaikki kentät!";
    }
}

$otsikko = "Lisää hahmo";

require 'head.php';
require 'nav.php';

?>

<main>
    <h1>Lisää hahmo</h1>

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

        <button type="submit">Tallenna hahmo</button>
    </form>

    <p><a href="index.php">Takaisin etusivulle</a></p>
</main>

<?php require 'footer.php'; ?>
