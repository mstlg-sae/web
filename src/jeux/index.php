<?php
session_start();
include("./../function/php_lib.php");
$meilleur = is_logged() ? meilleur_score_escape($_SESSION['login']) : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jeux - BIT//ARCADE</title>
  <link rel="stylesheet" href="./../assets/style.css">
</head>
<body>
  <header>
    <div class="conteneur">
      <a class="logo" href="./../index.php">
        <img src="./../assets/logo.png" alt="Logo BIT//ARCADE">
        <span>BIT//ARCADE</span>
      </a>
      <nav>
        <a href="./../index.php">Accueil</a>
        <a href="./../jeux/index.php" class="actif">Jeux</a>
        <?php
        inject_profil_button("./../compte/");
        ?>
      </nav>
    </div>
  </header>
  <main>
    <section class="blocprincipal">
      <div class="conteneur">
        <h1>Choisir un jeu.</h1>
      </div>
    </section>
    <section class="selection">
      <div class="conteneur">
        <div class="bloc">
          <article class="blocjeux">
            <h3>Escape Game</h3>
            <p>Sors de l'IUT en résolvant les énigmes des 8 bâtiments.</p>
            <?php if ($meilleur) { ?>
              <p>Ton meilleur score : <?= formater_nombre($meilleur) ?></p>
            <?php } ?>
            <a href="./escape_game/index.php" class="bouton">Jouer</a>
          </article>
          <article class="blocjeux">
            <h3>Bientôt</h3>
            <span class="bouton indisponible">Indisponible</span>
          </article>
          <article class="blocjeux">
            <h3>Bientôt</h3>
            <span class="bouton indisponible">Indisponible</span>
          </article>
        </div>
      </div>
    </section>
  </main>
  <footer>
    <div class="conteneur">
      <span>BIT//ARCADE</span>
    </div>
  </footer>
</body>
</html>
