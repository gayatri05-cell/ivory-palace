<?php
// All suite data lives here. Replace the sample values with your real details.
$suites = [
  'deluxe' => ['name'=>'Deluxe King Room', 'price'=>'12,999', 'img'=>20, 'size'=>'350 sq ft', 'guests'=>'2 Adults', 'bed'=>'King Bed', 'view'=>'City View',
    'text'=>'Elegant interiors, premium comfort and city views for a relaxing stay.',
    'amenities'=>['bed'=>'King Size Bed','breakfast'=>'Complimentary Breakfast','wifi-signal'=>'Free WiFi'],
    'highlights'=>['Plush king bed with premium linen','Work desk and reading chair','Rain shower bathroom','Tea and coffee station']],
  'executive' => ['name'=>'Executive Suite', 'price'=>'18,999', 'img'=>21, 'size'=>'550 sq ft', 'guests'=>'3 Guests', 'bed'=>'King Bed', 'view'=>'City View',
    'text'=>'Spacious luxury with sophisticated design and exclusive amenities.',
    'amenities'=>['bed'=>'King Size Bed','breakfast'=>'Complimentary Breakfast','wifi-signal'=>'Free WiFi','terrace'=>'Private Balcony'],
    'highlights'=>['Separate living area','Private balcony with city view','Spacious work desk','Walk-in rain shower']],
  'royal' => ['name'=>'Royal Heritage Suite', 'price'=>'29,999', 'img'=>22, 'size'=>'850 sq ft', 'guests'=>'4 Guests', 'bed'=>'King Bed', 'view'=>'Garden View',
    'text'=>'Inspired by royal heritage, offering timeless elegance and exceptional comfort.',
    'amenities'=>['bed'=>'King Size Bed','breakfast'=>'Complimentary Breakfast','wifi-signal'=>'Free WiFi','bath'=>'Luxury Bathroom','terrace'=>'Private Balcony'],
    'highlights'=>['Lounge with heritage-inspired décor','Private balcony overlooking the garden','Soaking tub and rain shower','Tea and coffee station']],
  'presidential' => ['name'=>'Presidential Suite', 'price'=>'59,999', 'img'=>23, 'size'=>'1,800 sq ft', 'guests'=>'4 Guests', 'bed'=>'King Bed', 'view'=>'Panoramic View',
    'text'=>'Unparalleled luxury with breathtaking views and world-class service.',
    'amenities'=>['bed'=>'King Size Bed','breakfast'=>'Complimentary Breakfast','wifi-signal'=>'Free WiFi','terrace'=>'Private Balcony','bath-1'=>'Jacuzzi','kitchen-set'=>'Private Kitchen','pool'=>'Private Pool'],
    'highlights'=>['Living and dining areas','Private pool and jacuzzi','Fully fitted private kitchen','Panoramic balcony']],
];
$key = $_GET['suite'] ?? 'deluxe';
if (!is_string($key) || !isset($suites[$key])) $key = 'deluxe';
$room = $suites[$key];
include 'include/header.php';
?>
<link rel="stylesheet" href="assets/css/suite-detail.css">

<div class="hero position-relative main-banner" data-bg="assets/img/gallery/<?= $room['img'] ?>.png" style="background-image:url('assets/img/gallery/<?= $room['img'] ?>.png')">
  <div class="container position-relative">
    <span class="eyebrow">ROOMS &amp; SUITES</span>
    <h1><?= $room['name'] ?></h1>
    <p><?= $room['text'] ?></p>
  </div>
</div>

<main>
  <section class="section">
    <div class="container">
      <div class="row g-5 justify-content-center">
        <div class="col-lg-10">
          <span class="eyebrow">THE EXPERIENCE</span>
          <h2 class="section-title">A space to slow down</h2>
          <p><?= $room['text'] ?> Settle into warm lighting, soft furnishings and thoughtful details, with attentive service whenever you need it.</p>

          <div class="suite-facts">
            <div><small>Size</small><strong><?= $room['size'] ?></strong></div>
            <div><small>Guests</small><strong><?= $room['guests'] ?></strong></div>
            <div><small>Bed</small><strong><?= $room['bed'] ?></strong></div>
            <div><small>View</small><strong><?= $room['view'] ?></strong></div>
          </div>

          <h2 class="section-title">Amenities</h2>
          <div class="row g-3 text-center">
            <?php foreach ($room['amenities'] as $icon => $label): ?>
              <div class="col-6 col-md-3">
                <div class="aminity-box"><i class="flaticon-<?= $icon ?>"></i><h6><?= $label ?></h6></div>
              </div>
            <?php endforeach; ?>
          </div>

          <h2 class="section-title suite-gap">Suite Highlights</h2>
          <ul class="suite-list">
            <?php foreach ($room['highlights'] as $item): ?>
              <li><?= $item ?></li>
            <?php endforeach; ?>
          </ul>
          <h2 class="section-title">Good to Know</h2>
          <div class="suite-facts">
            <div><small>Check in</small><strong>2:00 PM</strong></div>
            <div><small>Check out</small><strong>12:00 PM</strong></div>
            <div><small>Cancellation</small><strong>Free up to 48 hrs</strong></div>
          </div>
        </div>

     
      </div>
    </div>
  </section>

  <section class="container pb-5">
    <h2 class="section-title text-center mb-4">Gallery</h2>
    <div class="row g-3 zoom-gallery">
      <?php foreach ([$room['img'], 1, 2, 3] as $n): ?>
        <div class="col-6 col-md-3">
          <a href="assets/img/gallery/<?= $n ?>.png" data-source="assets/img/gallery/<?= $n ?>.png" class="gallery-link">
            <img src="assets/img/gallery/<?= $n ?>.png" alt="<?= $room['name'] ?>">
            <span class="overlay"><i class="ti ti-eye"></i></span>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="container pb-5">
    <h2 class="section-title text-center mb-4">Other Suites</h2>
    <div class="row g-4 justify-content-center">
      <?php foreach ($suites as $id => $other): if ($id === $key) continue; ?>
        <div class="col-md-4">
          <div class="room-card position-relative h-100">
            <img src="assets/img/gallery/<?= $other['img'] ?>.png" alt="<?= $other['name'] ?>">
            <div class="price">₹<?= $other['price'] ?> / Night</div>
            <div class="p-3">
              <h6><?= $other['name'] ?></h6>
              <p><?= $other['text'] ?></p>
              <a href="suite-detail.php?suite=<?= $id ?>" class="btn-luxury w-100">Explore Suite <i class="ti ti-arrow-up-right"></i></a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<script>
const today = new Date().toLocaleDateString('en-CA');
document.getElementById('checkin').min = today;
document.getElementById('checkout').min = today;
document.getElementById('bookingForm').addEventListener('submit', function (e) {
  e.preventDefault();
  const checkin = this.querySelector('#checkin').value;
  const checkout = this.querySelector('#checkout');
  checkout.setCustomValidity(checkout.value > checkin ? '' : 'Check out must be after check in');
  if (!this.reportValidity()) return;
  const body = `Name: ${this.querySelector('#name').value}\nSuite: ${this.dataset.suite}\nCheck in: ${checkin}\nCheck out: ${checkout.value}`;
  location.href = 'mailto:reservations@theivorypalace.com?subject=' +
    encodeURIComponent('Booking request: ' + this.dataset.suite) + '&body=' + encodeURIComponent(body);
});
document.getElementById('checkout').addEventListener('input', e => e.target.setCustomValidity(''));
</script>

<?php include 'include/footer.php'; ?>
