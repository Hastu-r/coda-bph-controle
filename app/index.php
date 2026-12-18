<?php

require_once 'inc/page.inc.php';

const NOMBRE_ALLUMETTES = 21;
$afficheAllumettes = "";

// il faudrait limiter le nombre de choix d'input mais impossible sans internet
// Le plus simple aurait été de juste afficher le nombres d'allumettes restantes et de pouvoir choisir
// entre 0 et 3, mon truc est un peu nul
function afficherAllumettes(int $nbAllumettes, string $afficheAllumettes): string {
    for ($i = 1; $i <= $nbAllumettes; $i++) {
        $afficheAllumettes .= <<<HTML
            <p>o----  $i</p>
        HTML;
    }
    $afficheAllumettes .= <<<HTML
        <p>Nombres d'allumettes restantes : $nbAllumettes</p>
    HTML;
    return $afficheAllumettes;
}

$afficheAllumettes = afficherAllumettes(NOMBRE_ALLUMETTES, $afficheAllumettes);

$html = <<<HTML
    <h1>Jeu des allumettes</h1>

    <form action="" method="post">
        $afficheAllumettes
        <input type="submit" value="Jouer" />
    </form>
HTML;

echo (new HTMLPage('Le jeu des allumettes'))
    ->addContent($html)
    ->render();
