
<?php

// Haetaan ammatit XIVAPI-rajapinnasta
$url = "https://v2.xivapi.com/api/sheet/ClassJob?fields=Name,Abbreviation&limit=100";

$vastaus = file_get_contents($url);

// Muutetaan JSON-vastaus PHP-muotoon
$data = json_decode($vastaus, true);

?>

<h1>FFXIV-ammatit API:sta</h1>

<?php

// Tulostetaan haetut ammatit
foreach ($data['rows'] as $rivi) {

    $nimi = $rivi['fields']['Name'];

    if ($nimi != '') {
        echo htmlspecialchars($nimi) . "<br>";
    }
}

?>
