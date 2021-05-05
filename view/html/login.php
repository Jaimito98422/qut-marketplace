<!DOCTYPE html>

<html>
  <head>
        <title>QUT Marketplace</title>
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Cinzel&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/bootstrap.css">
        <link rel="icon" href="http://example.com/favicon.png">
        <link rel="shortcut icon" type="image/jpg" href="../images/qutlogotop.jpg">
  </head>
  <?php 
        if(isset($_SESSION["login"])){
          session_destroy();
          $_SESSION["login"] = false;
        }
      ?>
    <body id="loginBackground">
      <!-- MAKE ANOTHER NAV BAR UNDER THE LOGO SO THAT THE SEARCH BAR DOESNT GLTICH AND IS RESPONSIVE ALSO ADD THE OTHER TABS THERE-->
       <!-- opacity: 0.5;-->
       <!--Instead of electronics, arts and industrial add a category dropdown for nav bar example ebay, make the second tab thicker-->
       <?php include 'navbar.php'; ?>
      <div class="loginFormDiv">
        <form class="loginForm" action="../../model/pdoLogin.php" method="post">
            <div class="loginToQUTServices">
                <h2 class="loginServiceHeader">LOGIN TO QUT MARKETPLACE</h2>
            </div>
            <div class="form-group formLoginSpacing emailLabel">
              <label for="exampleInputEmail1">Username</label>
              <input type="text" class="form-control" name="loginUsername" id="loginUsername" required aria-describedby="emailHelp" placeholder="Username">
            </div>
            <div class="form-group formLoginSpacing">
              <label for="exampleInputPassword1">Password</label>
              <input type="password" class="form-control" name="loginPassword" id="loginPassword" required placeholder="Password">
            </div>
            <a class="registerButton" href="register.php">or Register</a>
            <div class="form-check formLoginSpacing">
              <input type="checkbox" class="form-check-input" id="exampleCheck1">
              <label class="form-check-label" for="exampleCheck1">Remember Me</label>
              <a class="forgotPassword" href="login.php">Forgot your password?</a>
            </div>
            <button type="submit" class="btn btn-primary loginButton">Login</button>
          </form>
      </div>
      <?php include 'footer.php'; ?>
    </body>
</html> 