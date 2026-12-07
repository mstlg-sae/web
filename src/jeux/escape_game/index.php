<?php
# Page d'introduction de l'escape game : scénario, règles et bouton pour commencer.
$root_folder = "./../../";
include("./function/lib_escape.php");
include("./function/bdd_interact.php");

# Meilleur score du joueur (0 s'il n'a encore jamais fini une partie)
$meilleur = (int) get_score();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Escape Game · BIT//ARCADE</title>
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
      <section class="intro">
        <figure class="photo">
          <img src="./assets/iut_velizy.jpg" alt="Photo de l'IUT de Vélizy" width="500" height="333">
          <figcaption>© UVSQ - Christian Lauté, 2010</figcaption>
        </figure>

        <div class="intro-texte">
          <p class="etiquette">Escape Game</p>
          <h1>Sortir de l'IUT</h1>
          <p class="lead">
            Tu viens d'entrer dans l'IUT de Vélizy. Pour en sortir, tu dois
            résoudre les énigmes des 8 bâtiments du campus.
          </p>
          <?php if ($meilleur > 0) { ?>
            <p class="meilleur">Ton meilleur score : <strong><?= number_format($meilleur, 0, ',', ' ') ?></strong></p>
          <?php } ?>
          <a class="bouton commencer" href="./map.php">Commencer</a>
          <?php if (isset($_GET['error']) && $_GET['error'] === "error_init") { ?>
            <p class="alerte" role="alert">Une erreur est survenue lors de l'initialisation de la partie. Réessaie dans un instant.</p>
          <?php } ?>
        </div>
      </section>

      <section class="regles-section">
        <h2>Les règles</h2>
        <ul class="regles">
          <li>
            <span class="regle-titre">4:00</span>
            <p>Un chrono global de 4 minutes (8 × 30 s) est partagé entre les 8 énigmes.</p>
          </li>
          <li>
            <span class="regle-titre">Pause</span>
            <p>Le chrono ne tourne que lorsqu'une énigme est ouverte. Entre deux énigmes, il s'arrête.</p>
          </li>
          <li>
            <span class="regle-titre">Score</span>
            <p>Ton score est le temps restant, en millisecondes.</p>
          </li>
          <li>
            <span class="regle-titre">Fin</span>
            <p>La partie se termine quand les 8 énigmes sont résolues, ou quand le temps est écoulé.</p>
          </li>
        </ul>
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
