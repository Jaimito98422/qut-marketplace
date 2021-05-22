<!DOCTYPE html>
<html>
  <?php include 'header.php'; ?>
    <body>
      <!-- MAKE ANOTHER NAV BAR UNDER THE LOGO SO THAT THE SEARCH BAR DOESNT GLTICH AND IS RESPONSIVE ALSO ADD THE OTHER TABS THERE-->
       <!-- opacity: 0.5;-->
       <!--Instead of electronics, arts and industrial add a category dropdown for nav bar example ebay, make the second tab thicker-->
       <?php include 'navbar.php'; ?>
      <!--This starts the carousel-->
      <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img class="d-block w-100" src="../images/banner1.png" alt="First slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="../images/banner1.png" alt="Second slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="../images/banner1.png" alt="Third slide">
          </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
        <div class="hero-text">
          <div class="hero-text-top">
            <p class="frontTitleMarket">QUT Marketplace</p>
          </div>
          <div class="hero-text-sub">
            <p class="frontTitleDesc">Develop your entrepreneurial capability with QUT. When you study or collaborate with us, 
              you'll have access to a wealth of high-level entrepreneur expertise, resources and networking opportunities.</p>
          </div>
        </div>
      </div>
       <!--This starts the items below-->
       <div class="homePageContent">
        <div class="homePageAlign">
          <div class="whatsNewBox">
            <p class="whatsNewTitle">What's New</p>
          </div>
          <h1 class="newsTitle">QUT Marketplace In The Making!</h1>
          <img src="../images/paintingMock.jpg" class="img-fluid newsImage">
          <h2 class="newsHeader">QUT Marketplace in the making! Soon to be released.</h2>
          <h4 class="newsText">Lorem ipsum dolor sit amet, consectetur 
            adipiscing elit. Sed quis porta nulla. Vestibulum accumsan 
            risus at nisl porta, at fermentum lorem placerat. Pellentesque 
            nisl nunc, facilisis id pellentesque in, consequat in velit.
             Sed dignissim vitae metus ac convallis. In hac habitasse platea 
             dictumst.</h4>
        </div>
       </div>
       <footer>
        <div id="footerOwn" class="aboutFooter" style="padding-bottom: 1vw;">
          <p id="footerText">&#169 2021 QUT Marketplace - All rights reserved.</p>
          <ul class="ulClass">
            <li class="footerOwnClass"><a href="https://www.facebook.com/"><img class="socialMedia" src="../images/facebook.png"></a></li>
            <li class="footerOwnClass"><a href="https://www.instagram.com/"><img class="socialMedia" src="../images/instagram.png"></a></li>
            <li class="footerOwnClass"><a href="https://twitter.com/"><img class="socialMedia" src="../images/twitter.png"></a></li>
            <li class="footerOwnClass"><a href="https://www.youtube.com/"><img class="socialMedia" src="../images/youtube.png"></a></li>
          </ul>
        </div>
</footer>
      <script>
        $('.carousel').carousel({
        interval: 5000
        })

        console.info(performance.navigation.type);
        if (performance.navigation.type == performance.navigation.TYPE_RELOAD) {
          location.replace("http://localhost/marketplace/view/html/index.php")
          }

          const $dropdown = $(".dropdown");
          const $dropdownToggle = $(".dropdown-toggle");
          const $dropdownMenu = $(".dropdown-menu");
          const showClass = "show";
          
          $(window).on("load resize", function() {
            if (this.matchMedia("(min-width: 768px)").matches) {
              $dropdown.hover(
                function() {
                  const $this = $(this);
                  $this.addClass(showClass);
                  $this.find($dropdownToggle).attr("aria-expanded", "true");
                  $this.find($dropdownMenu).addClass(showClass);
                },
                function() {
                  const $this = $(this);
                  $this.removeClass(showClass);
                  $this.find($dropdownToggle).attr("aria-expanded", "false");
                  $this.find($dropdownMenu).removeClass(showClass);
                }
              );
            } else {
              $dropdown.off("mouseenter mouseleave");
            }
          });
      </script>
    </body>
</html>