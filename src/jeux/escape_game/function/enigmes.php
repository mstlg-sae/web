<?php
# Les réponses restent côté serveur : elles ne sont jamais envoyées au navigateur.

const NB_ENIGMES = 8;

const ENIGMES = [
    1 => ['nom' => "Garros",                    'reponses' => [17]],
    2 => ['nom' => "Boucher",                   'reponses' => [200]],
    3 => ['nom' => "Bastié",                    'reponses' => [60]],
    4 => ['nom' => "Saint-Exupéry",             'reponses' => [1.2]],
    5 => ['nom' => "Mermoz",                    'reponses' => [13]],
    6 => ['nom' => "Blériot",                   'reponses' => [28]],
    7 => ['nom' => "Ancienne loge du gardien",  'reponses' => [10]],
    8 => ['nom' => "Bâtiment modulaire (BDE)",  'reponses' => [4, -3]],
];

const TOLERANCE = 0.001;

function normaliser_nombre(string $saisie): ?float
{
    $texte = trim($saisie);
    $texte = str_replace(['€', ' ', "\xC2\xA0"], '', $texte);
    $texte = str_replace([',', '−'], ['.', '-'], $texte);

    if (preg_match('/^[+-]?[0-9]+(\.[0-9]+)?$/', $texte) !== 1) {
        return null;
    }
    return (float) $texte;
}

function verifier_reponse(int $numero, array $saisies): bool
{
    $attendues = ENIGMES[$numero]['reponses'];

    $nombres = [];
    foreach ($saisies as $saisie) {
        $nombre = normaliser_nombre((string) $saisie);
        if ($nombre === null) {
            return false;
        }
        $nombres[] = $nombre;
    }
    if (count($nombres) !== count($attendues)) {
        return false;
    }

    sort($nombres);
    sort($attendues);
    foreach ($attendues as $i => $attendue) {
        if (abs($nombres[$i] - $attendue) > TOLERANCE) {
            return false;
        }
    }
    return true;
}
