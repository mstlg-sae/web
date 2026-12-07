<?php
# Les 8 énigmes : nom du bâtiment et réponses attendues.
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

# Écart toléré entre la réponse du joueur et la réponse attendue
const TOLERANCE = 0.001;

/**
 * Transforme la saisie du joueur en nombre ("1,20 €" devient 1.2).
 * @return float|null null si la saisie n'est pas un nombre
 */
function normaliser_nombre(string $saisie): ?float
{
    $texte = trim($saisie);
    # On retire le symbole €, les espaces (y compris l'espace insécable)
    $texte = str_replace(['€', ' ', "\xC2\xA0"], '', $texte);
    # La virgule française et le vrai signe moins (−) sont acceptés
    $texte = str_replace([',', '−'], ['.', '-'], $texte);

    if (preg_match('/^[+-]?[0-9]+(\.[0-9]+)?$/', $texte) !== 1) {
        return null;
    }
    return (float) $texte;
}

/**
 * Vérifie les réponses du joueur pour une énigme.
 * @param int   $numero Numéro du bâtiment (1 à 8)
 * @param array $saisies Textes saisis (un seul champ, sauf pour l'énigme 8)
 */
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

    # On trie les deux listes : l'ordre des solutions n'a pas d'importance
    sort($nombres);
    sort($attendues);
    foreach ($attendues as $i => $attendue) {
        if (abs($nombres[$i] - $attendue) > TOLERANCE) {
            return false;
        }
    }
    return true;
}
