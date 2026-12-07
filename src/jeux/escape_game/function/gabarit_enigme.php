<?php
# Gabarit commun des 8 énigmes.
# Chaque BATn.php définit ces variables puis inclut ce fichier :
#   $numero   : numéro du bâtiment (1 à 8)
#   $titre    : titre de l'énigme
#   $question : énoncé
#   $champs   : un texte d'aide (placeholder) par champ de réponse
#
# La réponse est vérifiée ici, côté serveur (voir enigmes.php).

include_once __DIR__ . "/progression.php";

escape_init();
escape_mettre_en_pause();   # on compte le temps passé sur l'énigme précédente

$etat    = "ouverte";   # ouverte, resolue (déjà faite) ou termine (partie finie)
$message = "";
$classe  = "";
$fin     = false;       # true : on prévient le plan pour qu'il ferme la fenêtre
$envoi   = ($_SERVER['REQUEST_METHOD'] === 'POST');

if (escape_est_termine()) {
    # La partie est finie (8 énigmes faites ou temps écoulé) : on refuse l'énigme
    $etat = "termine";
    $fin  = true;
    http_response_code(403);
} elseif (escape_est_resolue($numero)) {
    # Énigme déjà faite : pas de formulaire, et un envoi est refusé
    $etat = "resolue";
    if ($envoi) {
        http_response_code(403);
    }
} elseif ($envoi) {
    # On récupère les champs rep1, rep2... envoyés par le formulaire
    $saisies = [];
    foreach ($champs as $i => $aide) {
        $saisies[] = $_POST["rep" . ($i + 1)] ?? "";
    }

    if (verifier_reponse($numero, $saisies)) {
        escape_resoudre($numero);
        $etat    = "resolue";
        $message = "Bravo, énigme résolue !";
        $classe  = "bravo";
        $fin     = true;
        if (escape_est_termine()) {
            $message = "Bravo, tu as résolu les 8 énigmes !";
        }
    } elseif (escape_est_termine()) {
        # Réponse envoyée trop tard : le temps s'est écoulé pendant la saisie
        $etat = "termine";
        $fin  = true;
    } else {
        $message = "Raté, essaie encore.";
        $classe  = "rate";
    }
}

# Tant que l'énigme est ouverte, le chrono tourne
if ($etat === "ouverte") {
    escape_demarrer_chrono();
}
$restant = escape_temps_restant();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Énigme <?= $numero ?> · BIT//ARCADE</title>
  <link rel="stylesheet" href="./../../../assets/style.css">
  <link rel="stylesheet" href="./../assets/escape.css">
  <link rel="stylesheet" href="./../assets/enigme.css">
  <script src="./../function/chrono.js"></script>
  <script src="./../function/enigme.js"></script>
</head>
<body>
  <div class="enigme" data-fin="<?= $fin ? 1 : 0 ?>">
    <div class="enigme-entete">
      <p class="numero">Bâtiment <?= $numero ?> · <?= htmlspecialchars(ENIGMES[$numero]['nom']) ?></p>
      <div class="chrono" data-restant="<?= round($restant, 1) ?>" data-actif="<?= $etat === "ouverte" ? 1 : 0 ?>">
        <span class="chrono-temps"><?= escape_formater_temps($restant) ?></span>
      </div>
    </div>

    <h1><?= htmlspecialchars($titre) ?></h1>

<?php if ($etat === "ouverte") { ?>
    <p class="question"><?= htmlspecialchars($question) ?></p>

    <form method="post">
      <div class="champs">
<?php foreach ($champs as $i => $aide) { ?>
        <input type="text" name="rep<?= $i + 1 ?>" placeholder="<?= htmlspecialchars($aide) ?>" autocomplete="off" required>
<?php } ?>
      </div>
      <button class="bouton" type="submit">Valider</button>
    </form>
    <p class="message <?= $classe ?>"><?= $message ?></p>

<?php } elseif ($etat === "resolue") { ?>
    <p class="etat"><?= $message !== "" ? $message : "Énigme déjà résolue ✓" ?></p>

<?php } else { ?>
    <p class="etat perdu">
      <?= escape_temps_ecoule() ? "Temps écoulé !" : "La partie est terminée." ?>
    </p>
<?php } ?>
  </div>
</body>
</html>
