<?php
session_start();
include("./function/php_lib.php");
$classement = classement_escape(10);
$moi = is_logged() ? $_SESSION['login'] : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil - BIT//ARCADE</title>
  <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
  <header>
    <div class="conteneur">
      <a class="logo" href="index.php">
        <img src="./assets/logo.png" alt="Logo BIT//ARCADE">
        <span>BIT//ARCADE</span>
      </a>
      <nav>
        <a href="index.php" class="actif">Accueil</a>
        <a href="./jeux/index.php">Jeux</a>
        <?php
        inject_profil_button("./compte/");
        ?>
        
      </nav>
    </div>
  </header>
  <main>
    <section class="blocprincipal">
      <div class="conteneur">
        <h1>Parcours la liste,<br>choisis un jeu<br>et amuse-toi !</h1>
        <a class="bouton" href="./jeux/index.php">Voir les jeux</a>
      </div>
    </section>
    <section class="classement">
      <div class="conteneur">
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
            <tr<?php if ($ligne['username'] === $moi) { echo ' class="moi"'; } ?>>
              <td><?php echo $i + 1; ?></td>
              <td><?php echo htmlspecialchars($ligne['username']); ?></td>
              <td><?php echo formater_nombre($ligne['score']); ?></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
        <?php } ?>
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
