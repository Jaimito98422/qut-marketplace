<?php
    //ini_set("display_errors", "off");
    //this turns off sql errors
    //php code at the bottom of index page
    require("../controller/databaseCon.php");
    session_start();
    try {
        $username = $_SESSION["username"];
        $stmt = $conn->prepare("SELECT userID FROM user WHERE username=:user");
        $stmt->bindParam(':user', $username);
        $stmt->execute();
        $loginResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $_SESSION['userID'] = $loginResult;
        //You have to use fetchALL(PDO::FETCH_ASSOC); to print out data from database
        //Use the below to print out stuff, $row['column name'];
        /*
        foreach($loginResult as $row)
        {
            echo $row['userID'];
        }
        */
        header("Location: ../view/html/index.php");
    }
    catch (PDOException $e) {
        $e->getMessage();
        die();
    }
?>