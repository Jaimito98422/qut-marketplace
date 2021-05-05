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
      <div class="container-fluid pushDownItems">
        <div class="row">
          <div class="col-md-4"> 
            <div class="thumbnail">
              <a href="html/electronics.php" target="_blank">
                <p class="galleryFrontDesc" id="moveToFeatured">Electronics</p>
                <div class="caption">
                  <img class="galleryImage" src="../images/shirt.jpg">
                </div>
                <p class="itemHeader">Header</p>
                <p class="itemDescription">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent at euismod odio, sed rhoncus ex. Maecenas posuere viverra enim, 
                  sit amet vehicula ligula vulputate eget. In feugiat, leo nec faucibus dapibus, ipsum tellus maximus tellus, sit amet pharetra nunc dolor viverra risus. 
                  Suspendisse congue quam at leo tincidunt, et pretium leo viverra.</p>
              </a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="thumbnail">
              <a href="html/arts.php" target="_blank">
                <p class="galleryFrontDesc">Arts</p>
                <div class="caption">
                  <img class="galleryImage" src="../images/womenClothes.jpg">
                </div>
                <p class="itemHeader">Header</p>
                <p class="itemDescription">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent at euismod odio, sed rhoncus ex. Maecenas posuere viverra enim, 
                  sit amet vehicula ligula vulputate eget. In feugiat, leo nec faucibus dapibus, ipsum tellus maximus tellus, sit amet pharetra nunc dolor viverra risus. 
                  Suspendisse congue quam at leo tincidunt, et pretium leo viverra.</p>
              </a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="thumbnail">
              <a href="html/industrial.php" target="_blank">
                <p class="galleryFrontDesc">Industrial</p>
                <div class="caption">
                  <img class="galleryImage" src="../images/accessoriesImage.jpg">
                </div>
                <p class="itemHeader">Header</p>
                <p class="itemDescription">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent at euismod odio, sed rhoncus ex. Maecenas posuere viverra enim, 
                  sit amet vehicula ligula vulputate eget. In feugiat, leo nec faucibus dapibus, ipsum tellus maximus tellus, sit amet pharetra nunc dolor viverra risus. 
                  Suspendisse congue quam at leo tincidunt, et pretium leo viverra.</p>
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php include 'footer.php'; ?>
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