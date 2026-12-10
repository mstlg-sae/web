  <?php
  session_start();
  include("./../function/php_lib.php");
  is_logged_redirect("./index.php?error=no_session");
  right_profil_page("./","adminsys");
  $meilleur = meilleur_score_escape($_SESSION['login']);
  ?>
<!DOCTYPE html>
<html lang="fr">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon profil - BIT//ARCADE</title>
  <link rel="stylesheet" href="./../assets/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a class="logo" href="./../index.php" aria-label="BIT//ARCADE, accueil">
        <img src="./../assets/logo.png" alt="Logo BIT//ARCADE">
        BIT//ARCADE
      </a>
      <nav class="nav" aria-label="Navigation principale">
        <a href="./../index.php">Accueil</a>
        <a href="./../jeux/index.php">Jeux</a>
        <?php
        inject_profil_button("./");
        ?>
      </nav>
    </div>
  </header>
  <main>
    <div class="container">
      <h1>Mon profil</h1>

      <hr class="divider">

      <p class="label">Joueur connecté</p>
      <p class="player" id="pseudo"><?php echo htmlspecialchars($_SESSION['login'])?></p>
      <p class="note-player">Compte administrateur système</p>
      <hr class="divider">

      <p class="label">Escape Game</p>
      <p class="score-jeu">
        <?php echo $meilleur ? "Meilleur score : " . formater_nombre($meilleur) : "Pas encore joué"; ?>
      </p>
      <a class="btn" href="./../jeux/escape_game/index.php">Jouer</a>
      <hr class="divider">

      <a class="btn" href="logout.php?redirect=1&location=./index.php">Se déconnecter</a>
    </div>
  </main>
  <footer class="site-footer">
    <div class="container">
      <span>BIT//ARCADE</span>
    </div>
  </footer>
</body>
</html>
