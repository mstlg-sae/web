<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($root_folder)) {
    $root_folder = "./../../../";
}
include_once($root_folder . "function/php_lib.php");
is_logged_redirect($root_folder . "compte/index.php?error=no_session");
