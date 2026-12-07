<?php
# Écran de fin : résultat de la partie (victoire ou temps écoulé).
$root_folder = "./../../";
include("./function/lib_escape.php");
include("./function/progression.php");

init();   # s'assure que la ligne de partie existe en base (pour get_score)
escape_init();
escape_mettre_en_pause();

# On n'arrive ici qu'une fois la partie finie
if (!escape_est_termine()) {
    header("Location: map.php");
    exit;
}

$nb_resolues = escape_nb_resolues();
$gagne       = ($nb_resolues === NB_ENIGMES);
$score       = escape_score();
$meilleur    = (int) get_score();
$record      = ($score > 0 && $score >= $meilleur);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $gagne ? "Sorti de l'IUT" : "Temps écoulé" ?> · BIT//ARCADE</title>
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
        <p class="etiquette">Escape Game</p>
        <?php if ($gagne) { ?>
          <h1>Tu es sorti de l'IUT !</h1>
          <p class="lead">Les 8 énigmes sont résolues : la porte s'ouvre devant toi. Bravo !</p>
        <?php } else { ?>
          <h1>Temps écoulé</h1>
          <p class="lead">Tu n'as pas pu sortir à temps : il restait des énigmes à résoudre.</p>
        <?php } ?>

        <div class="panneau">
          <div class="stats">
            <div class="stat">
              <p class="label">Énigmes résolues</p>
              <p class="valeur"><?= $nb_resolues ?>/<?= NB_ENIGMES ?></p>
            </div>
            <div class="stat">
              <p class="label">Temps utilisé</p>
              <p class="valeur"><?= escape_formater_temps(escape_temps_utilise()) ?></p>
            </div>
            <div class="stat">
              <p class="label">Score de la partie</p>
              <p class="valeur"><?= number_format($score, 0, ',', ' ') ?></p>
            </div>
            <div class="stat">
              <p class="label">Meilleur score</p>
              <p class="valeur"><?= number_format($meilleur, 0, ',', ' ') ?></p>
            </div>
          </div>
          <?php if ($record) { ?>
            <p class="record">Nouveau meilleur score !</p>
          <?php } ?>
        </div>

        <div class="actions">
          <!-- Rejouer : rejouer.php remet la progression à zéro (le meilleur score est conservé) -->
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
      <span class="page">BIT//ARCADE · SAE 2025-2026 · IUT de Vélizy</span>
    </div>
  </footer>
</body>
</html>
