<?php
$pageTitle   = 'Accommodation';
$currentPage = 'hotel.php';
require_once 'header.php';

$rooms = [
  ['double', 'Cosy double', 99, ['A relaxing room for two', 'Comfortable double bed', 'Nearby partner hotel'],        'Choose double', false],
  ['family', 'Family room', 99, ['Room to unwind together', 'Space for the little explorers', 'Nearby partner hotel'], 'Choose family', true],
  ['twin',   'Twin room',   99, ['A comfortable shared stay', 'Two separate beds', 'Nearby partner hotel'],             'Choose twin',   false],
];
?>

  <main id="main-content" class="container py-5 mt-lg-4">
    <div class="page-intro">
      <span class="eyebrow">Accommodation</span>
      <h1>Stay a little longer</h1>
      <p>Turn your zoo day into a family getaway with our recommended partner hotels located nearby.</p>
    </div>

    <div class="row g-4 price-row mb-5">
      <?php foreach ($rooms as [$key, $name, $price, $features, $btn, $featured]): ?>
        <div class="col-md-4">
          <div class="card-price h-100 d-flex flex-column<?= $featured ? ' featured' : '' ?>">
            <h2 class="mb-4"><?= $name ?></h2>
            <p class="price mb-3">£<?= $price ?></p>
            <p class="fs-5 mb-3">per room, per night</p>
            <ul class="mb-4">
              <?php foreach ($features as $f): ?>
                <li><i class="bi bi-check-lg" aria-hidden="true"></i><?= $f ?></li>
              <?php endforeach; ?>
            </ul>
            <a href="booking-form.php?type=hotel&amp;room=<?= $key ?>" class="btn btn-teal w-100"><?= $btn ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <section class="panel-white p-4 p-lg-5" aria-label="About our partner hotels">
      <div class="row g-4 g-lg-5 align-items-center mb-5">
        <div class="col-md-6"><div class="ratio ratio-4x3 img-round"><img src="images/hotel-room.jpg" alt="Bright double hotel room" class="img-cover"></div></div>
        <div class="col-md-6">
          <h2 class="display-6 mb-4">Rest after a wild day</h2>
          <p class="fs-4">After exploring the zoo, settle into a comfortable room at one of our nearby partner hotels. Choose a stay that suits your adventure.</p>
          <p class="fs-5 text-navy mb-0">Room availability and hotel details are confirmed when you book. Zoo admission is booked separately.</p>
        </div>
      </div>
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-md-6"><div class="ratio ratio-16x9 img-round"><img src="images/hotel-lounge.jpg" alt="Cosy hotel lounge with sofas" class="img-cover"></div></div>
        <div class="col-md-6">
          <h2 class="display-6 mb-4">Make time for more</h2>
          <p class="fs-4">Plan your visit, pick your room and enjoy a slower start the next morning. A little extra time makes a lovely family memory.</p>
          <a href="booking.php?type=hotel" class="btn btn-teal">Plan your stay</a>
        </div>
      </div>
    </section>
  </main>

<?php require_once 'footer.php'; ?>
