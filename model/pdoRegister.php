<?php 

require("../controller/databaseCon.php");
session_start();

if(!empty($_POST)){
    $username = !empty($_POST['registerUsername']) ? $_POST['registerUsername']: null;
    $password = !empty($_POST['registerPassword']) ? $_POST['registerPassword']: null;
    $studentID = !empty($_POST['registerStudentID']) ? $_POST['registerStudentID']: null;
    $usertype = '1';

    try{
        $sql = "INSERT INTO user(username, password, studentID, userTypeID) VALUES (:userName, :pass, :studentID, :userType)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':userName', $username);
        $stmt->bindValue(':pass', $password);
        $stmt->bindValue(':studentID', $studentID);
        $stmt->bindValue(':userType', $usertype);
        $result = $stmt->execute();

        $_SESSION["username"] = $username;
        $_SESSION["login"] = true;
        header("Location: ../view/html/index.php");
        
    } catch(PDOException $e){
        header("Location: ../view/html/register.php");
    }
}

?>
