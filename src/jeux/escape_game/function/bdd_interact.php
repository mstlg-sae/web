<?php
include_once __DIR__ . "/lib_escape.php";
$table_escape_game = "escape_game";
$login = $_SESSION["login"];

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

function init(): bool
{
    if (check_init()) {
        return true;
    }
    return init_game();
}

function init_game(): bool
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

    // GREATEST : on garde le meilleur score, pour pouvoir rejouer et l'améliorer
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