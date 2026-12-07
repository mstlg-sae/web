<?php
# Rejouer : remet la progression de la session à zéro, puis retourne au plan.
# La base n'est pas modifiée : la table garde seulement la trace des parties finies.
$root_folder = "./../../";
include("./function/lib_escape.php");
include("./function/progression.php");

escape_init();
escape_mettre_en_pause();

# Uniquement en POST et une fois la partie finie : on ne peut pas relancer le chrono en cours de partie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && escape_est_termine()) {
    escape_reset();
}

header("Location: map.php");
exit;
