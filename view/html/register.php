<!DOCTYPE html>
<html>
  <?php include 'header.php'; ?>
    <body id="loginBackground">
      <!-- MAKE ANOTHER NAV BAR UNDER THE LOGO SO THAT THE SEARCH BAR DOESNT GLTICH AND IS RESPONSIVE ALSO ADD THE OTHER TABS THERE-->
       <!-- opacity: 0.5;-->
       <!--Instead of electronics, arts and industrial add a category dropdown for nav bar example ebay, make the second tab thicker-->
       <?php include 'navbar.php'; ?>
      <div class="loginFormDiv">
        <form class="loginForm" action="../../model/pdoRegister.php" method="post">
            <div class="loginToQUTServices">
                <h2 class="loginServiceHeader">REGISTRATION QUT MARKETPLACE</h2>
            </div>
            <div class="form-group formLoginSpacing emailLabel">
              <label for="exampleInputEmail1">Username</label>
              <input type="text" required  maxlength="20" name="registerUsername" class="form-control" id="registerUsername" aria-describedby="emailHelp" placeholder="Username max 20 characters">
            </div>
            <div class="form-group formLoginSpacing">
              <label for="exampleInputPassword1">Password</label>
              <input type="password" maxlength="20" required name="registerPassword" class="form-control" id="registerPassword" placeholder="Password max 20 characters">
            </div>
            <div class="form-group formLoginSpacing">
                <label for="exampleInputEmail1">Student ID</label>
                <input type="number" maxlength="8" class="form-control" name="registerStudentID" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Student ID Numbers Only">
            </div>
            <a class="orLoginButton" href="login.php">or Login</a>
            <button type="submit" class="btn btn-primary loginButton">Register</button>
          </form>
      </div>
      <?php include 'footer.php'; ?>
    </body>
</html> 