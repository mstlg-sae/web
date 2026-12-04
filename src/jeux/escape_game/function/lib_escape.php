  <?php
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
 // pour les liens/redirects # override si deja setup avant
  if(!isset($root_folder)){
    $root_folder = "./../../../";
  }
  include($root_folder . "function/php_lib.php");
  is_logged_redirect($root_folder . "compte/index.php?error=no_session");
  ?>