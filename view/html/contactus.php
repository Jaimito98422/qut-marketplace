<!DOCTYPE html>
<html>
  <?php include 'header.php'; ?>
    <body>
      <!-- MAKE ANOTHER NAV BAR UNDER THE LOGO SO THAT THE SEARCH BAR DOESNT GLTICH AND IS RESPONSIVE ALSO ADD THE OTHER TABS THERE-->
       <!-- opacity: 0.5;-->
       <!--Instead of electronics, arts and industrial add a category dropdown for nav bar example ebay, make the second tab thicker-->
       <?php include 'navbar.php'; ?>
      <!--End of Nav-->
      <!--Body Content-->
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
            <p class="frontTitleMarket">Contact Us</p>
          </div>
          <div class="hero-text-sub">
            <p class="frontTitleDesc">Contact Us desc When you study or collaborate with us, 
              you'll have access to a wealth of high-level entrepreneur expertise, resources and networking opportunities.</p>
          </div>
        </div>
      </div>
      <div class="contactHeaderBox">
        <h1 class="contactHeader">Contact Us</h1>
      </div>
      <div class="referenceLinkDiv">
        <a class="referenceLink" href="index.php">Homepage</a>
        <a class="referenceLinkSeperator">|</a>
        <a class="referenceLink2" href="contactus.php">Contact Us</a>
      </div>
      <div class="getInTouchDiv">
          <p class="getInTouch">Get In Touch</p>
      </div>
      <!-- <div class="contactDetailsDiv">
        <p class="contactDetailsTitle">Contact Details:</p>
        <p class="contactDetailsContent">Phone Number: (07) 3138 200</p>
        <p class="contactDetailsContent">Address: 2 George St, Brisbane City QLD 4000</p>
        <div class="referenceLinkDiv">
            <a class="HiQLinkReference" href="index.php">Homepage</a>
            <a class="referenceLinkSeperatorContact">|</a>
            <a class="QUTChatBotReference" href="contactus.php">Contact Us</a>
        </div>
    </div> -->
    <div class="card cardCustom">
        <h5 class="card-header">Contact details:</h5>
        <div class="card-body">
            <p class="contactDetailsContent">Phone Number: (07) 3138 200</p>
            <p class="contactDetailsContent">Address: 2 George St, Brisbane City QLD 4000</p>
            <div class="referenceLinkDiv">
                <a class="HiQLinkReference" href="https://qutvirtual4.qut.edu.au/group/student/home">HiQ</a>
                <a class="referenceLinkSeperatorContact">|</a>
                <a class="QUTChatBotReference" href="https://chatbot.qut.edu.au/">QUT ChatBot</a>
            </div>
        </div>
      </div>
    <div class="mapContainer">
    <div class="map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3539.742785356514!2d153.02622411550885!3d-27.47726598288781!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b915a104c721d41%3A0xaeb9c00d1ef00171!2sQUT%20Gardens%20Point%20Campus.!5e0!3m2!1sen!2sau!4v1618042306565!5m2!1sen!2sau" style="border:0; height: 500px; width: 80%; margin-bottom: 5%;" allowfullscreen="" loading="lazy"></iframe>
      </div>
      </div>
      <?php include 'footer.php'; ?>
      <script> 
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