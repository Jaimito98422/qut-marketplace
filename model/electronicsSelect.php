<?php

    try {
        //Selecting all items from the database where ID = 2 which corresponds to Electronics Category
        $stmt = $conn->prepare("SELECT * FROM storeitems WHERE storeItemsCategoryID=2");
        $stmt->bindParam(':user', $username);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        //Below it prints every column in the database for each row.
        foreach($result as $row)
        {
            echo "<div class=\"card featuredProductCards\" style=\"width: 18rem;\">
            <img class=\"card-img-top\" src='../images/";
            echo $row['itemImage'];
            echo "'alt=\"Card image cap\"><div class=\"card-body\">";
            echo "<h4 class\"card-title\">Price: $";
            echo $row['itemPrice'];
            echo "<h5 class=\"card-title\">Item Name: ";
            echo $row['itemName'];
            echo "</h5><h5 class=\"card-title\">Quantity: ";
            echo $row['itemQuantity'];
            echo "</h5><p class=\"card-text productDescShowCase\">";
            echo $row['itemDesc'];
            echo "</p>
            <a href=\"#\" class=\"btn btn-primary\">Add to cart</a>
            </div>
            </div>";
        }
    }
        catch (PDOException $e) {
            $e->getMessage();
            die();
        }

?>
