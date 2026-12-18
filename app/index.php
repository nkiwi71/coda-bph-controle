<?php

require_once 'inc/page.inc.php';


$partieTermine = false;
$phpTake = 0;


if (isset($_POST['take'], $_POST['remaining'])) {
    $take = (int)$_POST['take'];
    $remaining = (int)$_POST['remaining'];
    
    $nombreAllumettes = max(0, $remaining - $take);
    
    if ($nombreAllumettes <= 0) {
        echo "Vous avez pris la dernière allumette, vous avez perdu!";
        $partieTermine = true;
    } 

    else {
        $phpTake = rand(1, min(3, $nombreAllumettes));
        $nombreAllumettes = max(0, $nombreAllumettes - $phpTake);
        
        if ($nombreAllumettes <= 0) {
            echo "PHP a pris la dernière allumette, PHP a perdu!";
            $partieTermine = true;
        }
    }
} 

else {
    $nombreAllumettes = 21;
}

if (!$partieTermine) {
    if ($phpTake > 0) {
        echo "PHP retire $phpTake allumettes";
    }


$allumettes = str_repeat('|', $nombreAllumettes);

$page = new HTMLPage('Le jeu des allumettes');

echo <<<HTML
    <h1>Le jeu des allumettes</h1>
    <p>$allumettes</p>
    <p>Nombre d'allumettes: $nombreAllumettes</p>
    <form method="post">
        <label for="nombre">Nombre d'allumettes à retirer:</label>
        <input type="number" id="nombre" name="take" min="1" max="3" required>
        <input type="hidden" name="remaining" value="$nombreAllumettes">
        <button type="submit">Retirer</button>
    </form>
    HTML;
}
?>