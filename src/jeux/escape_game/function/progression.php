<?php
# Session : $_SESSION['escape'] = resolues, temps_utilise, debut, termine, temps_ecoule, score.
# Le chrono ne tourne que lorsqu'une énigme est ouverte, et il est calculé côté serveur :
# temps restant = DUREE_TOTALE - temps_utilise - (maintenant - debut).

include_once __DIR__ . "/bdd_interact.php";
include_once __DIR__ . "/enigmes.php";

const DUREE_TOTALE = 240;
const POINTS_PAR_NIVEAU = 200;
const BONUS_FIN = 1000;

function escape_reset(): void
{
    $_SESSION['escape'] = [
        'joueur'        => $_SESSION['login'],
        'resolues'      => [],
        'temps_utilise' => 0.0,
        'debut'         => null,
        'termine'       => false,
        'temps_ecoule'  => false,
        'score'         => 0,
    ];
}

function escape_init(): void
{
    if (!isset($_SESSION['escape']) || $_SESSION['escape']['joueur'] !== $_SESSION['login']) {
        escape_reset();
    }
}

function escape_est_termine(): bool
{
    return $_SESSION['escape']['termine'];
}

function escape_temps_ecoule(): bool
{
    return $_SESSION['escape']['temps_ecoule'];
}

function escape_est_resolue(int $numero): bool
{
    return isset($_SESSION['escape']['resolues'][$numero]);
}

function escape_nb_resolues(): int
{
    return count($_SESSION['escape']['resolues']);
}


function escape_temps_utilise(): float
{
    $utilise = $_SESSION['escape']['temps_utilise'];
    if ($_SESSION['escape']['debut'] !== null) {
        $utilise += microtime(true) - $_SESSION['escape']['debut'];
    }
    return min($utilise, DUREE_TOTALE);
}

function escape_temps_restant(): float
{
    return DUREE_TOTALE - escape_temps_utilise();
}

function escape_formater_temps(float $secondes): string
{
    $secondes = (int) ceil($secondes);
    return sprintf("%02d:%02d", intdiv($secondes, 60), $secondes % 60);
}

function escape_mettre_en_pause(): void
{
    if ($_SESSION['escape']['debut'] !== null) {
        $_SESSION['escape']['temps_utilise'] += microtime(true) - $_SESSION['escape']['debut'];
        $_SESSION['escape']['debut'] = null;
    }
    if (!escape_est_termine() && $_SESSION['escape']['temps_utilise'] >= DUREE_TOTALE) {
        escape_terminer(true);
    }
}

function escape_demarrer_chrono(): void
{
    if (!escape_est_termine()) {
        $_SESSION['escape']['debut'] = microtime(true);
    }
}

function escape_resoudre(int $numero): void
{
    escape_mettre_en_pause();
    if (escape_est_termine() || escape_est_resolue($numero)) {
        return;
    }
    $_SESSION['escape']['resolues'][$numero] = true;
    if (escape_nb_resolues() === NB_ENIGMES) {
        escape_terminer(false);
    }
}

// Score = a x 200 + b + c
// a : bâtiments résolus, b : millisecondes restantes, c : bonus de 1000 si les 8 sont résolus
function escape_calculer_score(int $niveaux, float $restant_s, bool $tout_reussi): int
{
    $b = (int) round(max($restant_s, 0) * 1000);
    $c = $tout_reussi ? BONUS_FIN : 0;
    return $niveaux * POINTS_PAR_NIVEAU + $b + $c;
}

function escape_terminer(bool $temps_ecoule): void
{
    if (escape_est_termine()) {
        return;
    }
    $restant = $temps_ecoule ? 0 : escape_temps_restant();
    $score   = escape_calculer_score(escape_nb_resolues(), $restant, escape_nb_resolues() === NB_ENIGMES);

    $_SESSION['escape']['termine']      = true;
    $_SESSION['escape']['temps_ecoule'] = $temps_ecoule;
    $_SESSION['escape']['score']        = $score;

    init();
    finish_game($score);
}
