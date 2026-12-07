<?php
# Plan du campus : le joueur choisit un bâtiment, son énigme s'ouvre dans une fenêtre.
$root_folder = "./../../";
include("./function/lib_escape.php");
include("./function/progression.php");

# La ligne de partie du joueur doit exister en base
if (!init()) {
    header("Location: index.php?error=error_init");
    exit;
}

escape_init();
escape_mettre_en_pause();   # le plan est affiché : aucune énigme n'est ouverte

# Partie finie (8 énigmes résolues ou temps écoulé) : on affiche le résultat
if (escape_est_termine()) {
    header("Location: succes.php");
    exit;
}

$restant = escape_temps_restant();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Plan du campus - BIT//ARCADE</title>
  <link rel="stylesheet" href="<?= $root_folder ?>assets/style.css">
  <link rel="stylesheet" href="./assets/escape.css">
  <link rel="stylesheet" href="./assets/map.css">
  <script src="./function/chrono.js"></script>
  <script src="./function/map.js"></script>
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
    <div class="conteneur large">
      <h1>Plan du campus</h1>

      <div class="disposition">
        <!-- Colonne de gauche : le plan -->
        <div class="carte">
          <map name="primary">
            <!-- Chaque zone ouvre l'énigme dans l'iframe nommée « enigme » -->
            <area shape="rect" coords="244,94,286,253" href="./minigame/BAT1.php" target="enigme" alt="Aller à l'énigme du bâtiment 1 : Garros">
            <area shape="poly" coords="232,253,359,253,359,387,282,387,282,292,232,292" href="./minigame/BAT2.php" target="enigme" alt="Aller à l'énigme du bâtiment 2 : Boucher">
            <area shape="rect" coords="360,92,724,285" href="./minigame/BAT3.php" target="enigme" alt="Aller à l'énigme du bâtiment 3 : Bastié">
            <area shape="poly" coords="98,390,108,390,108,383,141,383,142,378,158,378,159,384,169,384,168,392,222,394,220,466,166,465,165,460,71,457" href="./minigame/BAT4.php" target="enigme" alt="Aller à l'énigme du bâtiment 4 : Saint-Exupéry">
            <area shape="poly" coords="480,332,622,336,621,376,634,377,634,382,672,383,670,431,532,426,533,385,549,385,549,380,480,378,480,372,451,371,451,365,480,365" href="./minigame/BAT5.php" target="enigme" alt="Aller à l'énigme du bâtiment 5 : Mermoz">
            <area shape="circle" coords="420,435,58" href="./minigame/BAT6.php" target="enigme" alt="Aller à l'énigme du bâtiment 6 : Blériot">
            <area shape="rect" coords="535,472,700,522" href="./minigame/BAT7.php" target="enigme" alt="Aller à l'énigme du bâtiment 7 : Ancienne loge du gardien">
            <area shape="poly" coords="238,462,333,463,333,492,341,492,340,522,221,520,221,491,238,491" href="./minigame/BAT8.php" target="enigme" alt="Aller à l'énigme du bâtiment 8 : Bâtiment modulaire (BDE)">
          </map>
          <div class="plan">
            <img src="./assets/map.png" usemap="#primary" alt="Plan de l'IUT de Vélizy">
            <!-- Calque où map.js dessine le contour du bâtiment survolé -->
            <svg id="contour" width="873" height="553"></svg>
          </div>
        </div>

        <!-- Colonne de droite : progression puis énigme -->
        <aside class="colonne">
          <section class="panneau">
            <h2>Progression</h2>
            <ul class="defis">
<?php foreach (ENIGMES as $numero => $enigme) { ?>
              <li>
                <a href="./minigame/BAT<?= $numero ?>.php" target="enigme" class="<?= escape_est_resolue($numero) ? "resolu" : "" ?>">
                  <span>Bâtiment <?= $numero ?> - <?= htmlspecialchars($enigme['nom']) ?></span>
                  <span class="defi-etat"><?= escape_est_resolue($numero) ? "Fait" : "À faire" ?></span>
                </a>
              </li>
<?php } ?>
            </ul>
            <p class="bilan">
              <span>Terminé : <?= escape_nb_resolues() ?>/<?= NB_ENIGMES ?></span>
              <!-- Le chrono tourne dans l'énigme ouverte : ici, valeur au chargement du plan -->
              <span>Temps restant :
                <span class="chrono" data-restant="<?= round($restant, 1) ?>" data-actif="0"><span class="chrono-temps"><?= escape_formater_temps($restant) ?></span></span>
              </span>
            </p>
          </section>

          <section class="panneau">
            <h2>Énigme</h2>
            <iframe name="enigme" src="./minigame/accueil.html" title="Énigme du bâtiment choisi"></iframe>
          </section>
        </aside>
      </div>
    </div>
  </main>

  <footer>
    <div class="conteneur">
      <span>BIT//ARCADE</span>
    </div>
  </footer>
</body>
</html>
