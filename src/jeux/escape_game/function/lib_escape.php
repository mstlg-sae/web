  <?php
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
  $root_fs  = __DIR__ . "/../../";       // pour include()
  $root_url = "./../../";                 // pour les liens/redirects
  include($root_fs . "function/php_lib.php");
  is_logged_redirect($root_url . "compte/index.php?error=no_session");
  ?>