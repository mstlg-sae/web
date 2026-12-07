<?php
# Progression du joueur dans l'escape game.
# Tout est stocké dans la session PHP, sous $_SESSION['escape'] :
#   joueur        : identifiant du joueur (pour ne pas mélanger deux comptes)
#   resolues      : numéros des bâtiments résolus, ex. [1 => true, 5 => true]
#   temps_utilise : secondes déjà consommées par les énigmes fermées
#   debut         : instant d'ouverture de l'énigme en cours (null si aucune)
#   termine       : la partie est finie (8 énigmes résolues ou temps écoulé)
#   temps_ecoule  : la partie s'est finie parce que le temps est écoulé
#   score         : score de cette partie (temps restant en millisecondes)
#
# Le chrono global ne tourne que lorsqu'une énigme est ouverte :
# temps restant = DUREE_TOTALE - temps_utilise - (maintenant - debut).

include_once __DIR__ . "/bdd_interact.php";
include_once __DIR__ . "/enigmes.php";

const DUREE_TOTALE = 240;   # budget global : 4 minutes pour les 8 énigmes

// ===============================================================
// ÉTAT DE LA PARTIE
// ===============================================================

/** Crée une partie vierge dans la session (aussi utilisé pour rejouer). */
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

/** À appeler en début de page : crée la partie si elle n'existe pas encore. */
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

function escape_score(): int
{
    return $_SESSION['escape']['score'];
}

// ===============================================================
// CHRONO GLOBAL
// ===============================================================

/** Secondes consommées depuis le début de la partie (énigme ouverte comprise). */
function escape_temps_utilise(): float
{
    $utilise = $_SESSION['escape']['temps_utilise'];
    if ($_SESSION['escape']['debut'] !== null) {
        $utilise += microtime(true) - $_SESSION['escape']['debut'];
    }
    return min($utilise, DUREE_TOTALE);
}

/** Secondes restantes (jamais négatif). */
function escape_temps_restant(): float
{
    return DUREE_TOTALE - escape_temps_utilise();
}

/** Met une durée en secondes au format mm:ss. */
function escape_formater_temps(float $secondes): string
{
    $secondes = (int) ceil($secondes);
    return sprintf("%02d:%02d", intdiv($secondes, 60), $secondes % 60);
}

/**
 * Arrête le chrono : le temps de l'énigme ouverte est ajouté au temps utilisé.
 * Si le budget est épuisé, la partie se termine.
 * Appelée à chaque chargement de page (plan, énigme, succès).
 */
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

/** Lance le chrono : une énigme vient de s'ouvrir. */
function escape_demarrer_chrono(): void
{
    if (!escape_est_termine()) {
        $_SESSION['escape']['debut'] = microtime(true);
    }
}

// ===============================================================
// RÉSOLUTION ET FIN DE PARTIE
// ===============================================================

/**
 * Enregistre une énigme résolue. Si c'était la dernière, la partie se termine.
 * Sans effet si la partie est finie ou si l'énigme était déjà résolue.
 */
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

/**
 * Termine la partie et enregistre le score en base (une seule fois).
 * Score = temps restant en millisecondes (0 si le temps est écoulé).
 * Le chrono doit déjà être en pause.
 */
function escape_terminer(bool $temps_ecoule): void
{
    if (escape_est_termine()) {
        return;
    }
    $score = (int) round(escape_temps_restant() * 1000);

    $_SESSION['escape']['termine']      = true;
    $_SESSION['escape']['temps_ecoule'] = $temps_ecoule;
    $_SESSION['escape']['score']        = $score;

    # finish_game garde le meilleur score (GREATEST) : rejouer ne le fait pas baisser
    init();
    finish_game($score);
}
