<!DOCTYPE html>
<html>
  <?php include 'header.php'; ?>
    <body>
      <!-- MAKE ANOTHER NAV BAR UNDER THE LOGO SO THAT THE SEARCH BAR DOESNT GLTICH AND IS RESPONSIVE ALSO ADD THE OTHER TABS THERE-->
       <!-- opacity: 0.5;-->
       <!--Instead of electronics, arts and industrial add a category dropdown for nav bar example ebay, make the second tab thicker-->
       <?php include 'navbar.php'; ?>
      <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
          <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img class="d-block w-100" src="../images/banner2.png" alt="First slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="../images/bannerCovid.png" alt="Second slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="../images/bannerInnovation.jpg" alt="Third slide">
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
      </div>
      <div class="featuredBoxTitle">
          <p class="featuredTitle">Featured</p>
      </div>
      <div class="featuredProducts">
        <div class="card featuredProductCards" style="width: 18rem;">
          <img class="card-img-top" src="../images/poster.jpg" alt="Card image cap">
          <div class="card-body">
            <h5 class="card-title">Poster</h5>
            <p class="card-text productDescShowCase">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
            <a href="#" class="btn btn-primary">Add to cart</a>
          </div>
        </div>
        <div class="card featuredProductCards" style="width: 18rem;">
          <img class="card-img-top" src="../images/poster.jpg" alt="Card image cap">
          <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <p class="card-text productDescShowCase">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
            <a href="#" class="btn btn-primary">Add to cart</a>
          </div>
        </div>
        <div class="card featuredProductCards" style="width: 18rem;">
          <img class="card-img-top" src="../images/poster.jpg" alt="Card image cap">
          <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <p class="card-text productDescShowCase">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
            <a href="#" class="btn btn-primary">Add to cart</a>
          </div>
        </div>
        <div class="card featuredProductCards" style="width: 18rem;">
          <img class="card-img-top" src="../images/poster.jpg" alt="Card image cap">
          <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <p class="card-text productDescShowCase">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
            <a href="#" class="btn btn-primary">Add to cart</a>
          </div>
        </div>
      </div>
      <?php include 'footer.php'; ?>
      <script>
        $('.carousel').carousel({
          interval: 4000
        })
       </script>
    </body>
</html> 