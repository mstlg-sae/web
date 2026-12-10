<?php
# Écran de fin : victoire ou temps écoulé.
$root_folder = "./../../";
include("./function/lib_escape.php");
include("./function/progression.php");

escape_init();
escape_mettre_en_pause();

# On n'arrive ici qu'une fois la partie finie
if (!escape_est_termine()) {
    header("Location: map.php");
    exit;
}

$nb_resolues = escape_nb_resolues();
$gagne       = ($nb_resolues === NB_ENIGMES);

# Détail du score (même calcul que dans escape_terminer)
$points_niveaux = $nb_resolues * POINTS_PAR_NIVEAU;
$bonus          = $gagne ? BONUS_FIN : 0;
$restant_ms     = $_SESSION['escape']['score'] - $points_niveaux - $bonus;
$meilleur       = get_score();

# Nombre avec un espace comme séparateur de milliers
function formater_nombre(int $n): string
{
    return number_format($n, 0, ',', ' ');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $gagne ? "Sorti de l'IUT" : "Temps écoulé" ?> - BIT//ARCADE</title>
  <link rel="stylesheet" href="<?= $root_folder ?>assets/style.css">
  <link rel="stylesheet" href="./assets/escape.css">
</head>
<body>
  <header>
    <div class="conteneur">
      <a class="logo" href="./../../index.php">
        <img src="./../../assets/logo.png" alt="Logo BIT//ARCADE">
        <span>BIT//ARCADE</span>
      </a>
      <nav>
        <a href="./../../index.php">Accueil</a>
        <a href="./../index.php" class="actif">Jeux</a>
        <?php inject_profil_button("./../../compte/"); ?>
      </nav>
    </div>
  </header>

  <main>
    <div class="conteneur">
      <section class="resultat <?= $gagne ? "" : "perdu" ?>">
        <h1><?= $gagne ? "Tu es sorti de l'IUT !" : "Temps écoulé" ?></h1>
        <p class="bilan-final">Bâtiments terminés : <?= $nb_resolues ?>/<?= NB_ENIGMES ?></p>
        <p class="bilan-final">Temps utilisé : <?= escape_formater_temps(escape_temps_utilise()) ?></p>
        <p class="bilan-final">Niveaux : <?= $nb_resolues ?> × <?= POINTS_PAR_NIVEAU ?> = <?= formater_nombre($points_niveaux) ?></p>
        <p class="bilan-final">Temps restant : <?= formater_nombre($restant_ms) ?> ms</p>
        <p class="bilan-final">Bonus : <?= formater_nombre($bonus) ?></p>
        <p class="bilan-final">Score : <?= formater_nombre($_SESSION['escape']['score']) ?></p>
        <?php if ($meilleur !== null) { ?>
          <p class="bilan-final">Meilleur score : <?= formater_nombre($meilleur) ?></p>
        <?php } ?>

        <div class="actions">
          <!-- rejouer.php remet la progression à zéro -->
          <form method="post" action="rejouer.php">
            <button class="bouton" type="submit">Rejouer</button>
          </form>
          <a class="btn" href="./../index.php">Retour aux jeux</a>
        </div>
      </section>
    </div>
  </main>

  <footer>
    <div class="conteneur">
      <span>BIT//ARCADE</span>
    </div>
  </footer>
</body>
</html>
