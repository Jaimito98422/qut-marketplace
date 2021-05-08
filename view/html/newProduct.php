<!DOCTYPE html>
<html>
  <?php include 'header.php'; ?>
    <?php 
    if($_SESSION['login'] == false)
    {
      header("Location: login.php");
    }

    ?>
    <body id="aboutBody">
      <!-- MAKE ANOTHER NAV BAR UNDER THE LOGO SO THAT THE SEARCH BAR DOESNT GLTICH AND IS RESPONSIVE ALSO ADD THE OTHER TABS THERE-->
       <!-- opacity: 0.5;-->
       <!--Instead of electronics, arts and industrial add a category dropdown for nav bar example ebay, make the second tab thicker-->
       <?php include 'navbar.php'; ?>
       <?php include 'addItemForm.php'; ?>
      <?php include 'footer.php'; ?>
    </body>
</html> 