<?php
session_start();
include("./../function/php_lib.php");
include("./../function/verify_nobot.php");
profil_page_onlogged("");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription · BIT//ARCADE</title>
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
      <form class="formulaire" action="signup-action.php" method="post">
        <p class="etiquette">Nouveau joueur</p>
        <h1>Inscription.</h1>
        <div class="champ">
          <label for="login">Email (login)</label>
          <input type="text" id="login" name="login" required>
        </div>
        <div class="champ">
          <label for="mdp">Mot de passe</label>
          <input type="password" id="mdp" name="mdp" required>
        </div>
        <div class="champ">
          <label for="mdp_repeat">Confirmer le mot de passe</label>
          <input type="password" id="mdp_repeat" name="mdp_repeat" required>
        </div>
        <div class="champ">
          <label for="secur">Question de sécurité</label>
          <?php 
              if(isset($_SESSION["nb1"])&& isset($_SESSION["nb2"])){
                echo "Combien fait ".$_SESSION["nb1"]." + ".$_SESSION["nb2"]." ?";
              }
          ?>
          <input type="text" id="secur" name="secur" required>
        </div>
        <button type="submit" class="bouton pleine-largeur">Créer mon compte →</button>
        <p class="bas">Déjà un compte ? <a href="index.php">Se connecter</a></p>
      </form>
      <?php
      
      if(isset($_GET['error'])){
        echo "<div class='error'><p class='error_text'>";
        if ($_GET['error']=="password_not_same") {
          echo "Les mots de passe ne sont pas identiques, saisissez deux fois le même mot de passe.";
        } elseif ($_GET['error']=="no_request") {
          echo "Les champs de nom d'utilisateur et de mot de passe doivent être fournis pour s'inscrire.";
        }elseif ($_GET['error']=="error_db") {
          echo "Une erreur est survenue au niveau de la base de données.";
        }elseif ($_GET['error']=="no_email") {
          echo "Le login n'est pas une adresse e-mail, saisissez une adresse valide pour continuer.";
        }elseif ($_GET['error']=="fatal_error_db") {
          echo "Une erreur est survenue au niveau de la base de données. Elle rend impossible la création du compte, veuillez contacter les administrateurs.";
        }elseif ($_GET['error']=="login_already_used"){
          echo "Ce nom d'utilisateur est déjà utilisé, choisissez-en un autre." ;
        }elseif ($_GET['error']=="weak_password"){
          echo "Le mot de passe choisi n'est pas assez sécurisé : il doit contenir au moins 8 caractères, dont une majuscule, une minuscule et un chiffre." ;
        }elseif ($_GET['error']=="empty_login"){
          echo "Le login ne peut pas être vide ni composé uniquement d'espaces." ;
        }elseif ($_GET['error']=="space_in_login"){
          echo "L'adresse e-mail n'est pas conforme." ;
        }elseif ($_GET['error']=="bots"){
          echo "La question de sécurité n'est pas valide." ;
        } else {
          echo "Une erreur est survenue lors de l'inscription.";
        }
        echo "</p><br><p class='error_code'>Code de l'erreur : '".htmlspecialchars($_GET['error'])."'</p></div>";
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
