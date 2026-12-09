
<?php

$url = "https://v2.xivapi.com/api/sheet/Item?fields=Name&rows=1675,1676,1677";

$vastaus = file_get_contents($url);

$tiedot = json_decode($vastaus);

foreach ($tiedot->rows as $esine) {
    echo "<li>" . $esine->fields->Name . "</li>";
}

echo "</ul>";
?>
