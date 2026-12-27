<?php
require __DIR__ . '/include/suites.php';
include 'include/header.php';
?>
<div class="hero position-relative main-banner" data-bg="assets/img/banner/5.jpg">
  <div class="overlay"></div>
  <div class="container position-relative">
    <span class="eyebrow">EXQUISITE STAYS &nbsp; — &nbsp; PRIVATE RETREATS</span>
    <h1>Spaces Made for <br><em>Serenity.</em></h1>
    <p>Discover beautifully appointed rooms and suites where comfort, elegance, and thoughtful details come together.</p>
  </div>
</div>
<main id="rooms-list">
  <section class="container mt-5 mb-5 section-space pt-5 pb-5" id="about">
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
</main>

<?php include 'include/footer.php'; ?>