<?php

require_once 'inc/page.inc.php';

const NOMBRE_ALLUMETTES = 21;
$afficheAllumettes = "";

function afficherAllumettes(int $nbAllumettes, string $afficheAllumettes): string {
    for ($i = 1; $i <= $nbAllumettes; $i++) {
        $afficheAllumettes .= <<<HTML
            <div>
                <p>o----</p>
                <input type="checkbox" id="$i" name="allumette">
                <label for="$i">$i</label>
            </div>
        HTML;
    }
    return $afficheAllumettes;
}

$afficheAllumettes = afficherAllumettes(NOMBRE_ALLUMETTES, $afficheAllumettes);

$html = <<<HTML
    <h1>Jeu des allumettes</h1>
    $afficheAllumettes

    <form action="" method="post">
HTML;

echo (new HTMLPage('Le jeu des allumettes'))
    ->addContent($html)
    ->render();
