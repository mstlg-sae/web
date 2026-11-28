<?php
session_start();
include("./../function/php_lib.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jeux · BIT//ARCADE</title>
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
        <p class="etiquette">Jeux disponibles</p>
        <h1>Choisir un jeu.</h1>
        <p>Mini-jeu, énigme, défi.<br>Choisis, joue, et tente de battre ton score.</p>
      </div>
    </section>
    <section class="selection">
      <div class="conteneur">
        <p>Sélection</p>
        <div class="bloc">
          <article class="blocjeux">
            <div class="blocjeu"><span>Genre 1 / Genre 2 si ya</span></div>
            <h3>ESCAPE GAME</h3>
            <p>Vous entrez au campus de L'IUT de Vélizy pour en sortir vous devez trouver la sortie en résolvant des énigmes mathématique.</p>
            <p class="touches">clicke sur un batiment de la carte pour voir les énigmes et les résoudre dans le temps impartie</p>
            <span class="bouton indisponible">Disponible</span>
            <a href="./escape_game/index.php" class="bouton">JOUER</a>
          </article>
          <article class="blocjeux">
            <div class="blocjeu"><span>Genre 1 / Genre 2 si ya</span></div>
            <h3>nom du jeu</h3>
            <p>description du jeu</p>
            <p class="touches">comment jouer au jeu touches tsa</p>
            <span class="bouton indisponible">Bientôt disponible</span>
          </article>
          <article class="blocjeux">
            <div class="blocjeu"><span>Genre 1 / Genre 2 si ya</span></div>
            <h3>nom du jeu</h3>
            <p>description du jeu</p>
            <p class="touches">comment jouer au jeu touches tsa</p>
            <span class="bouton indisponible">Bientôt disponible</span>
          </article>
        </div>
      </div>
    </section>
  </main>
  <footer>
    <div class="conteneur">
      <span>BIT//ARCADE</span>
      <span class="page">Jeux</span>
    </div>
  </footer>
</body>
</html>
