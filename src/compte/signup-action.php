<?php
session_start();
include("./../function/php_lib.php");
profil_page_onlogged("./");
if(isset($_SESSION["nb1"]) && isset($_SESSION["nb2"]) && isset($_POST["secur"])){
    if (!(($_SESSION["nb1"]+$_SESSION["nb2"])==$_POST["secur"])){
        header("Location: inscription.php?error=bots");
        exit;
    } else {
        unset($_SESSION["nb1"], $_SESSION["nb2"]);
    }
} else {
    header("Location: inscription.php?error=no_request");
    exit;
}
if (isset($_POST["mdp"]) && isset($_POST["login"]) && isset($_POST["mdp_repeat"])){
    $login = trim($_POST["login"]);
    if ($login !=$_POST["login"]){
        header("Location: inscription.php?error=space_in_login");
        exit;
    } 
    if(email_syntax_check($_POST["login"])==false){
        header("Location: inscription.php?error=no_email");
        exit;
    }
    if ($login === "") {
        header("Location: inscription.php?error=empty_login");
        exit;
    }
    if ($_POST["mdp_repeat"] == $_POST["mdp"]) {
        if (secure_password_check($_POST["mdp"])){

            $connect = connecter("localhost","root","!sae26!");
            if ($connect){
                $db = mysqli_select_db($connect, $base);
                if ($db) {
                $password_hash = md5($_POST["mdp"]);
                $sql_request = "SELECT COUNT(username) FROM ".$table_user." WHERE username= ?;";
                $statment_check = $connect->prepare($sql_request);
                $statment_check -> bind_param("s",$login);
                $sql_request_create_user = "INSERT INTO ".$table_user." (`username`, `password`) VALUES (?,?);";
                $statment_create_user = $connect->prepare($sql_request_create_user);
                $statment_create_user -> bind_param("ss",$login,$password_hash);
                $sql_request_create_user_role = "INSERT INTO ".$table_role." (`username`, `role`) VALUES (?,?);";
                $statment_create_user_role = $connect->prepare($sql_request_create_user_role);
                $statment_create_user_role -> bind_param("ss",$login,$base_role_signup);
                mysqli_stmt_execute($statment_check);
                $result = mysqli_stmt_get_result($statment_check);
                if ($result == false) {
                    disconnect($connect);
                    header("Location: inscription.php?error=error_db");
                    exit;
                }
                $check_login = $result->fetch_row();
                # transaction : le compte et son rôle sont créés ensemble ou pas du tout
                
                if ($check_login != NULL){
                    if ($check_login[0]==0){
                        $connect->begin_transaction();
                        if ($statment_create_user->execute()){
                            if ($statment_create_user_role->execute()){
                                $connect->commit(); 
                                disconnect($connect);
                                header("Location: index.php?info=sucess_signup");
                                exit;
                            } else {
                                $connect->rollback();
                                disconnect($connect);
                                header("Location: inscription.php?error=fatal_error_db");
                                exit; 
                            }
                        } else {
                            $connect->rollback();
                            disconnect($connect);
                            header("Location: inscription.php?error=error_db");
                            exit;
                        }
                    } else {
                        disconnect($connect);
                        header("Location: inscription.php?error=login_already_used");
                        exit; 
                    }
                } else {
                    disconnect($connect);
                    header("Location: inscription.php?error=no_db_available");
                    exit;   
                }
                } else {
                    disconnect($connect);
                    header("Location: inscription.php?error=no_db_available");
                    exit;
                }
            } else {
                header("Location: inscription.php?error=no_db_available");
                exit;
            }
        } else {
            header("Location: inscription.php?error=weak_password");
            exit;
        }
        
    } else {
        header("Location: inscription.php?error=password_not_same");
        exit;
    }
} else {
    header("Location: inscription.php?error=no_request");
    exit;
}
?>