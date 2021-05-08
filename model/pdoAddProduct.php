<?php
    //ini_set("display_errors", "off");
    //this turns off sql errors
    //php code at the bottom of index page
    require("../controller/databaseCon.php");
    session_start();
    if (!empty($_POST)) {
        if($_POST['productQuantity']>10){
            header("Location: ../view/html/newProduct.php");
        }

        if(!empty($_POST))
        {
            $pName = !empty($_POST['productName']) ? $_POST['productName']: null;
            $pQuantity = !empty($_POST['productQuantity']) ? $_POST['productQuantity']: null;
            $category = $_POST['category'];
            $sessionUserID = $_SESSION['userID'];
            $itemDesc = $_POST['itemDesc'];
            $productPrice = $_POST['productPrice'];
            
            foreach($sessionUserID as $row)
            {
                $userID = $row['userID'];
            }

            if($category == 'Arts')
            {
                $category = 1;
            }
            if($category == 'Electronics')
            {
                $category = 2;
            }
            if($category == 'Industrial')
            {
                $category = 3;
            }

            $date = date_create();
            $timestamp = date_timestamp_get($date);
            //This chunk of code renames the image to add the date_timestamp_get to the end of name
            //But before extension so that it doesn't override other images with the same name
            if (isset($_FILES['imageUpload'])) {
                $name = $_FILES['imageUpload']['name'];
                //end explode code found on stackoverflow
                $ext = end((explode(".", $name)));
                //pathinfo found on stackoverflow
                $filename = pathinfo($_FILES['imageUpload']['name'], PATHINFO_FILENAME);
                move_uploaded_file($_FILES['imageUpload']['tmp_name'], "../view/images/" . $_FILES['imageUpload'][''] . $timestamp . $filename . '.' . $ext);
                $image = $_FILES['imageUpload'][''] . $timestamp . $filename . '.' . $ext;
            } 
            
            try{
                $sql = "INSERT INTO storeitems(itemName, storeItemsCategoryID, itemQuantity, userID, itemDesc, itemPrice, itemImage) VALUES (:pName, :category, :quantity, :userID, :itemDesc, :productPrice, :itemImage)";
                $stmt = $conn->prepare($sql);
                $stmt->bindValue(':pName', $pName);
                $stmt->bindValue(':category', $category);
                $stmt->bindValue(':quantity', $pQuantity);
                $stmt->bindValue(':userID', $userID);
                $stmt->bindValue(':itemDesc', $itemDesc);
                $stmt->bindValue(':productPrice', $productPrice);
                $stmt->bindValue(':itemImage', $image);
                $result = $stmt->execute();

                header("Location: ../view/html/index.php");
            }
                catch(PDOException $e){
                
            }
        }
    }
?>