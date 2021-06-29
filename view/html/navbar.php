<!-- Each page includes this file so that you don't have to copy and 
paste the navbar code every time -->
<nav class="navbar navbar-light qut-bg-two">
        <a class="navbar-brand navbarAlign" href="index.php">
          <img src="../images/QUT-logo-768x374.png" width="30%" height="30%" alt="">
        </a>
        <a id="loginHide" class="navbar-brand loginText" href="login.php"><img src="../images/loginlock2.png" style="padding-right: 0.3vw; padding-bottom: 0.3vw;"/>Login</a>
        <!-- The lines below in php hide login button when logged in. Checks for session
        Also will add additional buttons when logged in -->
        <?php 
        if(isset($_SESSION['username']))
        {
          $username = $_SESSION["username"];
          echo "<script>";
          echo "document.getElementById(\"loginHide\").style.display = \"none\"";
          echo "</script>";
          echo "<div class=\"dropdown\">
          <button !important\" class=\"btn dropdown-toggle\" type=\"button\" id=\"dropdownMenuButton\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
            $username
          </button>
          <img src=\"../images/blank-profile-picture-973460_640.png\" width=\"77vw\" height=\"77vw\" alt=\"Profile Picture\">
          <div class=\"dropdown-menu\" aria-labelledby=\"dropdownMenuButton\">
            <a class=\"dropdown-item navbar-brand\" href=\"logout.php\">Logout</a>
            <a class=\"dropdown-item navbar-brand\" href=\"profile.php\">Profile</a>
            <a class=\"dropdown-item navbar-brand\" href=\"orderHistory.php\">My Order History</a>
            <a class=\"dropdown-item navbar-brand\" href=\"myListings.php\">My Listings</a>
          </div>
        </div>";
        } 
        ?>
      </nav>
      <!-- This is the contents of the navbar, where the dropdowns and links are -->
      <nav class="navbar navbar-expand-lg navbar-light qut-bg">
        <a class="navbar-brand navbarAlign" href="index.php">QUT Marketplace</a>
        <button class="navbar-toggler" type="button" style="border-color: #0a4a7e" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse navbarItemsAlign" id="navbarSupportedContent">
          <ul class="navbar-nav mr-auto">
            <div class="dropdown-divider"></div>
            <li class="nav-item active dropdown outlineNavItem">
              <a class="nav-link navbar-brand dropdown-toggle" href="#" id="navbarDropdown1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Products
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown1">
                <a class="dropdown-item navbar-brand" href="featured.php">Featured</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item navbar-brand" href="electronics.php">Electronics</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item navbar-brand" href="arts.php">Arts</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item navbar-brand" href="industrial.php">Industrial</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item navbar-brand" href="newProduct.php">Add New Listing</a>
              </div>
              </li>
              <div class="dropdown-divider"></div>
            <li class="nav-item active outlineNavItem">
             <a class="navbar-brand" id="navElement2" style="text-align: center;" href="about.php">About</a>
            </li>
            <div class="dropdown-divider"></div>
            <li class="nav-item active outlineNavItem">
              <a class="navbar-brand" id="navElement2" style="text-align: center;" href="services.php">Services</a>
             </li>
             <div class="dropdown-divider"></div>
            <li class="nav-item active outlineNavItem">
              <a class="navbar-brand" id="navElement3" style="text-align: center;" href="contactus.php">Contact Us</a>
            </li>
            <div class="dropdown-divider"></div>
          </ul>
          <form class="form-inline my-2 my-lg-0">
            <input class="form-control mr-sm-2" style="border-radius: 0%;" type="search" placeholder="Search for products..." aria-label="Search">
            <button class="btn btn-outline-dark my-2 my-sm-0 bg-light" type="submit">Search</button>
          </form>
        </div>
      </nav>