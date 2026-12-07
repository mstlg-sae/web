<?php
# override root
$root_folder = "./../../";
include("./function/lib_escape.php");

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Game · BIT//ARCADE</title>
    <!-- Le style commun du site BIT//ARCADE -->
    <?php
    echo '<link rel="stylesheet" href="'.$root_folder.'assets/style.css">';
    ?>
    
    <!-- Autre css -->
    <link rel="stylesheet" href="./assets/styles.css">
    <link rel="stylesheet" href="./assets/map.css">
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
    <main class="jeu">
    <div class="conteneur">
        <h1>Escape Game</h1>
        <p>Tu a été charger de trouver le trésor de l'iut et pour l'obtenir, <br>tu devra résoudre les égnimes de chaque batiment de celui-ci, <br>Bonne chance</p>
        
        <ul class="note_info">Information supplémentaire :
            <li>Tu a 30s pour résoudre chaque égnime alors sois rapide</li>
            <li>Le temps est compté en global, c'est à dire qu'il y un timer commun de 4min aux 8 énigmes (8*30s)</li>
            <li>Le temps est arrêté entre les énigmes si tu a besoin d'une pause</li>
            <li class="note_info_hightlight">Le temps restant en milliseconds sera ton SCORE finale.</li>
        </ul>
        <a href="./map.php">Commencer l'aventure</a>
        <div class="error">
            <?php
            if(isset($_GET["error"])){
                if($_GET['error']==="error_init"){
                    echo "Un erreur pour l'initialisation s'est produit";
                }
            }

            ?>
        </div>

    </div>
    </main>

    <footer>
        <div class="conteneur">
            <span>BIT//ARCADE</span>
            <span class="page">Escape Game/index.php</span>
        </div>
    </footer>
</body>

</html>