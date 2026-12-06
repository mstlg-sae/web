<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("./../../../function/php_lib.php");
# verify la session est valide ( joueur connecté)
is_logged_redirect("./../../../compte/index.php?error=no_session");
$table_escape_game = "escape_game";
$login = $_SESSION["login"];
// ===============================================================
// INITIALISATION
// ===============================================================

/**
 * Vérifie si une partie existe déjà pour l'utilisateur connecté.
 * Ouvre et ferme sa propre connexion.
 * @return bool
 */

function check_init(): bool
{
    global $table_escape_game, $login;

    $connect = connecter(DB_HOST, DB_USER, DB_PASS);
    if (!$connect) {
        return false;
    }
    if (!mysqli_select_db($connect, DB_NAME)) {
        disconnect($connect);
        return false;
    }

    $sql  = "SELECT COUNT(*) FROM `$table_escape_game` WHERE `username` = ?";
    $stmt = $connect->prepare($sql);
    if (!$stmt) {
        disconnect($connect);
        return false;
    }

    $stmt->bind_param("s", $login);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    disconnect($connect);
    return $count > 0;
}

/**
 * Orchestrateur : vérifie si la partie existe, sinon l'initialise.
 * @return bool true si une partie existe (déjà là ou créée à l'instant)
 */
function init(): bool
{
    if (check_init()) {
        return true;
    }
    return init_game();
}

/**
 * Insère la ligne de partie pour l'utilisateur connecté.
 * Ne fait AUCUNE vérification préalable — c'est le rôle de init().
 * Ouvre et ferme sa propre connexion.
 * @return bool true si l'insertion a réussi
 */
function init_game(): bool
{
    global $table_escape_game, $login;

    $connect = connecter(DB_HOST, DB_USER, DB_PASS); # defini dans php.lib
    if (!$connect) {
        return false;
    }
    if (!mysqli_select_db($connect, DB_NAME)) {
        disconnect($connect);
        return false;
    }

    $sql  = "INSERT INTO `$table_escape_game` (`username`, `Finished`, `Score`)
             VALUES (?, 0, 0)";
    $stmt = $connect->prepare($sql);
    if (!$stmt) {
        disconnect($connect);
        return false;
    }

    $stmt->bind_param("s", $login);
    $ok = $stmt->execute();
    $stmt->close();

    disconnect($connect);
    return $ok;
}
/**
 * Renvoie le score actuel de l'utilisateur connecté.
 * @return int|null null si la partie n'existe pas ou erreur BDD
 */
function get_score(): ?int
{
    global $table_escape_game, $login;

    $connect = connecter(DB_HOST, DB_USER, DB_PASS);
    if (!$connect) {
        return null;
    }
    if (!mysqli_select_db($connect, DB_NAME)) {
        disconnect($connect);
        return null;
    }

    $sql  = "SELECT `Score` FROM `$table_escape_game` WHERE `username` = ?";
    $stmt = $connect->prepare($sql);
    if (!$stmt) {
        disconnect($connect);
        return null;
    }

    $stmt->bind_param("s", $login);
    $stmt->execute();
    $stmt->bind_result($score);
    $found = $stmt->fetch();
    $stmt->close();

    disconnect($connect);
    return $found ? (int)$score : null;
}

/**
 * Indique si la partie de l'utilisateur connecté est terminée (Finished = 1).
 * @return bool
 */
function is_finished(): bool
{
    global $table_escape_game, $login;

    $connect = connecter(DB_HOST, DB_USER, DB_PASS);
    if (!$connect) {
        return false;
    }
    if (!mysqli_select_db($connect, DB_NAME)) {
        disconnect($connect);
        return false;
    }

    $sql  = "SELECT `Finished` FROM `$table_escape_game` WHERE `username` = ?";
    $stmt = $connect->prepare($sql);
    if (!$stmt) {
        disconnect($connect);
        return false;
    }

    $stmt->bind_param("s", $login);
    $stmt->execute();
    $stmt->bind_result($finished);
    $found = $stmt->fetch();
    $stmt->close();

    disconnect($connect);
    return $found && (int)$finished === 1;
}

/**
 * Termine la partie : passe Finished à 1 et enregistre le score
 * SEULEMENT s'il est supérieur au score actuel du joueur.
 * (permet de rejouer pour améliorer son score après avoir fini)
 *
 * @param int $score Score final de la partie qui vient de se terminer
 * @return bool true si la mise à jour a réussi
 */
function finish_game(int $score): bool
{
    global $table_escape_game, $login;

    $connect = connecter(DB_HOST, DB_USER, DB_PASS);
    if (!$connect) {
        return false;
    }
    if (!mysqli_select_db($connect, DB_NAME)) {
        disconnect($connect);
        return false;
    }

    // GREATEST(Score, ?) : garde le meilleur des deux scores.
    // Finished = 1 : idempotent, reste à 1 même si déjà fini.
    $sql  = "UPDATE `$table_escape_game`
             SET `Score` = GREATEST(`Score`, ?), `Finished` = 1
             WHERE `username` = ?";
    $stmt = $connect->prepare($sql);
    if (!$stmt) {
        disconnect($connect);
        return false;
    }

    $stmt->bind_param("is", $score, $login);
    $ok = $stmt->execute();
    $stmt->close();

    disconnect($connect);
    return $ok;
}
?>