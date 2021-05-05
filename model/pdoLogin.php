<?php
    //ini_set("display_errors", "off");
    //this turns off sql errors
    //php code at the bottom of index page
    require("../controller/databaseCon.php");
    session_start();
    if (!empty($_POST)) {
        $username = !empty($_POST['loginUsername']) ? $_POST['loginUsername']: null;
        $password = !empty($_POST['loginPassword']) ? $_POST['loginPassword']: null;
        try {
            $stmt = $conn->prepare("SELECT password FROM user WHERE username=:user");
            $stmt->bindParam(':user', $username);
            $stmt->execute();
            $loginResult = $stmt->fetch();
           
            if($password == $loginResult['password']){
                $_SESSION["username"] = $username;
                $_SESSION["login"]    = true;
                header("Location: ../view/html/index.php");
            } else{
                header("Location: ../view/html/login.php");
            }
        }
        catch (PDOException $e) {
            $e->getMessage();
            die();
        }
    }
?>