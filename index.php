<?php
require __DIR__ . '/include/suites.php';
include 'include/header.php';
?>
<!-- banner start -->
<section id="home" class="container-fluid main-banner position-relative" data-bg="assets/img/1.jpg">
  <div class="overlay"></div>
  <div class="row position-relative">
    <div class="col-md-6">
      <h6 class="text-warning">Welcome to The Ivory Palace</h6>
      <h1 class="hero-title">Where Royalty Meets Modern Luxury</h1>
      <p class="mb-5">Indulge in exquisite accommodations, world-class dining, and unparalleled comfort crafted for extraordinary stays.</p>
      <a href="contact" class="btn-luxury">Book Now</a>
    </div>
  </div>
</section>
<!-- banner end -->
<!-- about start  -->
<section id="about" class="container section-space mt-5 mb-5">
  <div class="row align-items-center">
    <div class="col-md-6 position-relative mb-4">
      <div class="about-img d-none d-md-block"></div>
      <img src="assets/img/2.jpg" alt="The Ivory Palace luxury hotel" width="100%" class="h-100">
    </div>
    <div class="col-md-6 mb-4">
      <h6 class="text-warning">About Us</h6>
      <h2 class="section-title mb-4">A Legacy of Luxury for Extraordinary Experiences</h2>
      <p class="text-justify">
        At The Ivory Palace, we believe that true luxury lies in the perfect balance of timeless elegance, exceptional hospitality, and unforgettable experiences. Inspired by the grandeur of royal palaces and designed with modern sophistication, our hotel offers a sanctuary where every detail is thoughtfully curated to provide unparalleled comfort and refinement.
      </p>
      <p class="text-justify mb-2">From exquisitely designed suites and world-class dining to personalized services and breathtaking spaces, every moment at The Ivory Palace is crafted to exceed expectations. Whether you're seeking a relaxing retreat, a romantic getaway, or a memorable celebration, our commitment to excellence ensures an experience that is both luxurious and deeply personal.</p>
      <a href="about" class="btn-luxury">More About Us</a>
    </div>
  </div>
</section>
<!-- about end -->
<!-- room start -->
<section id="rooms" class="container section-space mt-5 mb-5 pt-5">
  <div class="row justify-content-center">
    <div class="col-md-8 text-center">
      <h6 class="text-warning">Our Rooms</h6>
      <h2 class="section-title">Elegant Rooms & Signature Suites</h2>
      <p>Discover meticulously designed spaces where timeless elegance, modern comfort, and exceptional luxury come together to create an unforgettable stay.</p>
    </div>
  </div>
<div class="row">
      <?php foreach ($suites as $id => $room): ?>
        <div class="col-md-6 col-xl-3 mb-4">
          <div class="room-card position-relative h-100">
            <img src="assets/img/gallery/<?= $room['img'] ?>.png" alt="<?= $room['name'] ?>" width="100%" height="200">
            <div class="price">Price: ₹<?= $room['price'] ?> / Night</div>
            <div class="p-3">
              <h6><?= $room['name'] ?></h6>
              <ul class="d-flex gap-3 p-0 m-0 align-items-center list-unstyled">
                <?php foreach ($room['amenities'] as $icon => $label): ?>
                  <li><i class="flaticon-<?= $icon ?> fs-4" data-bs-toggle="tooltip" data-bs-title="<?= $label ?>"></i></li>
                <?php endforeach; ?>
              </ul>
              <p><?= $room['text'] ?></p>
              <a href="room-detail.php?suite=<?= $id ?>" class="btn-luxury w-100 d-block text-center">Explore Suite <i class="ti ti-arrow-up-right"></i></a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
</section>
<!-- room end  -->
<!-- aminity strat -->
<section id="amenities" class="container section-space mt-5 mb-5 pt-5">
  <div class="row justify-content-center">
    <div class="col-md-8 text-center">
      <h6 class="text-warning">WORLD-CLASS AMENITIES</h6>
      <h2 class="section-title">Experiences Unmatched Comfort</h2>
      <p>Discover a curated collection of premium amenities designed to elevate every moment of your stay with luxury, comfort, and sophistication.</p>
    </div>
  </div>
  <div class="row mt-5 justify-content-center">
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-pool"></i>
        <h6>Infinity Pool</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-croissant"></i>
        <h6>Fine Dining</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-resort"></i>
        <h6>Luxury Spa</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-wifi-signal"></i>
        <h6>Free Wifi</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-car"></i>
        <h6>Private Parking</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-smart-tv"></i>
        <h6>Smart Entertainment</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-air-conditioner"></i>
        <h6>Air Conditioning</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-kettle"></i>
        <h6>In-Room Tea </h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-house-keeping"></i>
        <h6>Daily Housekeeping</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-smartphone"></i>
        <h6> Concierge Service</h6>
      </div>
    </div>
    <div class="col-md-2 col-6 mb-4">
      <div class="aminity-box p-3 text-center">
        <i class="flaticon-terrace"></i>
        <h6>Private Balcony</h6>
      </div>
    </div>
  </div>
</section>
<!-- amminity end  -->
<!-- gallery start -->
<section id="gallery" class="container section-space mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8 text-center">
      <h6 class="text-warning">OUR GALLERY</h6>
      <h2 class="section-title">Moments of Elegance & Grandeur</h2>
      <p>Explore the timeless elegance, sophisticated interiors,
        and unforgettable experiences that define The Ivory Palace.</p>
    </div>
  </div>
  <div class="row justify-content-center zoom-gallery">
    <div class="col-md-3 mb-3">
      <a href="assets/img/gallery/1.png" data-source="assets/img/gallery/1.png" class="gallery-link">
        <img src="assets/img/gallery/1.png" alt="The Ivory Palace luxury hotel" width="100%" height="250px" class="ms-0">
        <span class="overlay">
          <i class="ti ti-eye-closed"></i>
        </span>
      </a>
    </div>
    <div class="col-md-3 mb-3">
      <a href="assets/img/gallery/2.png" data-source="assets/img/gallery/2.png" class="gallery-link">
        <img src="assets/img/gallery/2.png" alt="The Ivory Palace luxury hotel" width="100%" height="250px" class="ms-0">
        <span class="overlay">
          <i class="ti ti-eye-closed"></i>
        </span>
      </a>
    </div>
    <div class="col-md-3 mb-3">
      <a href="assets/img/gallery/3.png" data-source="assets/img/gallery/3.png" class="gallery-link">
        <img src="assets/img/gallery/3.png" alt="The Ivory Palace luxury hotel" width="100%" height="250px" class="ms-0">
        <span class="overlay">
          <i class="ti ti-eye-closed"></i>
        </span>
      </a>
    </div>
    <div class="col-md-3 mb-3">
      <a href="assets/img/gallery/4.png" data-source="assets/img/gallery/4.png" class="gallery-link">
        <img src="assets/img/gallery/4.png" alt="The Ivory Palace luxury hotel" width="100%" height="250px" class="ms-0">
        <span class="overlay">
          <i class="ti ti-eye-closed"></i>
        </span>
      </a>
    </div>
  </div>
  <div class="text-center">
      <a href="gallery" class="btn-luxury mt-4"> Explore Our Gallery <i class="bi bi-arrow-up-right ms-2"></i></a>
    </div>
</section>
<!-- gallery end -->

<!-- Fine Dining Section Start -->
<section class="fine-dining py-5">
  <div class="container py-5">

    <div class="row align-items-center g-5">

      <!-- Left Image -->
      <div class="col-lg-6">
        <div class="dining-image">
          <img src="assets/img/dining.png" alt="Luxury fine dining experience" class="img-fluid">
          <div class="dining-image-label">
            <span>THE ART OF</span>
            <h4>Fine Dining</h4>
          </div>
        </div>
      </div>

      <!-- Right Content -->
      <div class="col-lg-6">
        <span class="dining-subtitle">
          <i class="bi bi-stars"></i>
          EXCEPTIONAL CULINARY EXPERIENCES
        </span>

        <h2 class="dining-title mt-3">
          A Taste of <br>
          <span>Royal Elegance</span>
        </h2>

        <p class="dining-description mt-4">
          Discover a world of exquisite flavours, where
          exceptional ingredients meet culinary artistry.
          Every dish is thoughtfully prepared to create
          an unforgettable dining experience.
        </p>

        <div class="dining-features mt-4">
          <div>
            <i class="bi bi-cup-hot"></i>
            <span>Signature Cuisine</span>
          </div>

          <div>
            <i class="bi bi-award"></i>
            <span>Expert Chefs</span>
          </div>

          <div>
            <i class="bi bi-moon-stars"></i>
            <span>Elegant Ambience</span>
          </div>
        </div>

        <a href="menu" class="btn-luxury dining-btn mt-4">
          Explore Our Menu
          <i class="bi bi-arrow-up-right ms-2"></i>
        </a>
      </div>

    </div>

    <!-- Restaurant Highlights -->
    <div class="row mt-5 pt-5 g-4" id="restaurant-menu">

      <div class="col-md-4">
        <div class="dining-card">
          <img src="assets/img/food1.png" alt="Gourmet cuisine">
          <div class="dining-card-content">
            <span>01 / SIGNATURE</span>
            <h4>Gourmet Delights</h4>
            <p>Exquisite dishes crafted with passion and creativity.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="dining-card">
          <img src="assets/img/food2.png" alt="Fine dining">
          <div class="dining-card-content">
            <span>02 / EXPERIENCE</span>
            <h4>Elegant Dining</h4>
            <p>Enjoy exceptional flavours in a luxurious setting.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="dining-card">
          <img src="assets/img/food3.png" alt="Dessert selection">
          <div class="dining-card-content">
            <span>03 / INDULGENCE</span>
            <h4>Sweet Indulgence</h4>
            <p>Complete your experience with delightful desserts.</p>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>
<!-- Fine Dining Section End -->
<?php include 'include/footer.php'; ?>