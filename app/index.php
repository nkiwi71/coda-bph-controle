<?php

require_once 'inc/page.inc.php';

if ($_POST['take'] && $_POST['remaining']) {

    $take = (int)$_POST['take'];
    $remaining = (int)$_POST['remaining'];
    $nombreAllumettes =  max(0, $remaining - $take);

}
else {
    $nombreAllumettes = 21;
}

$allumettes = str_repeat('|', $nombreAllumettes);


$page = new HTMLPage('Le jeu des allumettes');

echo <<<HTML
    <h1>Le jeu des allumettes</h1>
    <p>$allumettes</p>
    <p>Nombre d'allumettes: $nombreAllumettes</p>
    <form method="post">
        <label for="nombre">Nombre d'allumettes à retirer:</label>
        <input type="number" id="nombre" name="take" min="1" max="3">
        <input type="hidden" name="remaining" value="$nombreAllumettes">
        <button type="submit">Retirer</button>
    </form>
HTML;


echo $page->render();