<?php
# Page de l'escape game : démarre la session et vérifie que le joueur est connecté.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
# Chemin vers src/ : la page peut le définir avant l'include (ex. map.php).
if (!isset($root_folder)) {
    $root_folder = "./../../../";
}
include_once($root_folder . "function/php_lib.php");
is_logged_redirect($root_folder . "compte/index.php?error=no_session");
