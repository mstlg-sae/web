<?php
session_start();
include("./../function/php_lib.php");
profil_page_onlogged("");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion · BIT//ARCADE</title>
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
        <a href="./../jeux/index.php">Jeux</a>
        <?php
        inject_profil_button("./");
        ?>
      </nav>
    </div>
  </header>
  <main>
    <div class="conteneur">
      <form class="formulaire" action="login-action.php" method="post">
        <h1>Connexion.</h1>
        <div class="champ">
          <label for="login">Identifiant</label>
          <input type="text" id="login" name="login" required>
        </div>
        <div class="champ">
          <label for="mdp">Mot de passe</label>
         <input type="password" id="mdp" name="mdp" required>
        </div>
        <button class="bouton" type="submit" style="width:100%">Se connecter</button>
        <p class="bas">Pas de compte ? <a href="inscription.php">Créer un compte</a></p>
      </form>
      <?php
      
      if(isset($_GET['error'])){
        echo "<div class='error'><p class='error_text'>";
        if ($_GET['error']=="wrong_login") {
          // affichage d'un message d'erreur en cas d'identifiant invalide
          echo "L'identifiant fourni n'est pas valide.";
        } elseif ($_GET['error']=="no_request") {
          // affichage d'un message d'erreur en cas de requètes d'authentification invalide
          // -> connection effectué mais requète invalide
          echo "Les champs de nom d'utilisateur et de mot de passe doivent être fournis pour se connecter.";
        }elseif ($_GET['error']=="no_role"){
          // Erreur en cas d'acquisition du rôle lors de la connection
          echo "Le rôle n'a pas pu être chargé lors de la connexion, veuillez contacter un administrateur." ;
        }elseif ($_GET['error']=="no_db_available"){
          // affichage d'un message d'erreur en cas de requètes d'authentification vide
          // -> tentative d'accès à un page pour personne connecté sans connection
          echo "La base de données est en erreur, veuillez contacter un administrateur." ;
        }elseif ($_GET['error']=="no_session"){
          // affichage d'un message d'erreur en cas de requètes d'authentification vide
          // -> tentative d'accès à un page pour personne connecté sans connection
          echo "Vous devez être connecté pour accéder à cette page." ;
        } else {
          // erreur générique
          echo "Une erreur est survenue lors de la connexion.";
        }
        echo "</p><br><p class='error_code'>Code de l'erreur : '".htmlspecialchars($_GET['error'])."'</p></div>";
      }
      if(isset($_GET['info'])) {
        echo "<div class='info'><p class='info_text'>";
        if ($_GET['info']=="sucess_signup") {
          // affichage d'un message d'erreur en cas d'identifiant invalide
          echo "Le compte a été créé, connectez-vous avec vos identifiants pour continuer.";
        } elseif ($_GET['info']=="sucess_change_mdp") {
          // affichage d'un message d'erreur en cas d'identifiant invalide
          echo "Le mot de passe a été changé.";
        }
        echo "</p></div>";
      }
      ?>
    </div>
  </main>
  <footer>
    <div class="conteneur">
      <span class="page">BIT//ARCADE · SAE 2025-2026 · IUT de Vélizy</span>
    </div>
  </footer>
</body>
</html>
<?php

?>
