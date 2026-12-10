<?php
$root_folder = "./../../";
include("./function/lib_escape.php");
$meilleur = meilleur_score_escape($_SESSION['login']);
$classement = classement_escape(10);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Escape Game - BIT//ARCADE</title>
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

  <main class="intro-fond">
    <div class="intro-disposition">
      <div class="intro-contenu">
        <h1>Sortir de l'IUT</h1>
        <p class="lead">
          Tu viens d'entrer dans l'IUT de Vélizy. Pour en sortir, tu dois
          résoudre l'énigme de chacun des 8 bâtiments du campus.
        </p>
        <ul class="regles">
          <li>Tu as 4:00 pour les 8 énigmes.</li>
          <li>Le chrono ne tourne que lorsqu'une énigme est ouverte.</li>
          <li>La partie se termine quand les 8 bâtiments sont faits ou que le temps est écoulé.</li>
          <li>Score : 200 points par bâtiment, plus le temps restant en millisecondes, plus 1 000 points si tu réussis les 8 bâtiments.</li>
        </ul>
        <?php if ($meilleur) { ?>
          <p class="score-jeu">Ton meilleur score : <?= formater_nombre($meilleur) ?></p>
        <?php } ?>
        <a class="bouton commencer" href="./map.php">Commencer</a>
        <?php if (isset($_GET['error']) && $_GET['error'] === "error_init") { ?>
          <p class="alerte" role="alert">Une erreur est survenue lors de l'initialisation de la partie. Réessaie dans un instant.</p>
        <?php } ?>
      </div>
      <section class="classement">
        <h2>Classement</h2>
        <?php if (empty($classement)) { ?>
        <p>Aucune partie terminée pour l'instant.</p>
        <?php } else { ?>
        <table>
          <thead>
            <tr><th>Rang</th><th>Joueur</th><th>Score</th></tr>
          </thead>
          <tbody>
            <?php foreach ($classement as $i => $ligne) { ?>
            <tr<?php if ($ligne['username'] === $_SESSION['login']) { echo ' class="moi"'; } ?>>
              <td><?php echo $i + 1; ?></td>
              <td><?php echo htmlspecialchars($ligne['username']); ?></td>
              <td><?php echo formater_nombre($ligne['score']); ?></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
        <?php } ?>
      </section>
    </div>
    <p class="credit">© UVSQ - Christian Lauté, 2010</p>
  </main>

  <footer>
    <div class="conteneur">
      <span>BIT//ARCADE</span>
    </div>
  </footer>
</body>
</html>
