<?php
$pageTitle     = 'Home';
$currentPage   = 'index.php';
$overlayHeader = true;   
require_once 'header.php';

$heroStyle = is_file(__DIR__ . '/images/hero.png') ? ' style="background-image: url(\'images/hero.png\')"' : '';

$explore = [
  ['Meet our Animals', 'red-panda.jpg', 'Red panda walking on grass',
   'Discover over 250 species and explore naturalistic habitats', 'animals.php', 'Explore Animals'],
  ['Accommodation', 'hotel-room.jpg', 'Hotel bedroom with a large window',
   'Relax at our recommended partner hotels located nearby', 'hotel-room.php', 'Explore Options'],
  ['Education', 'education.jpg', 'Children writing about a seedling',
   'Curriculum-aligned workshops and interactive learning', 'education.php', 'Get Resources'],
];
?>

  <main id="main-content">

    <section class="hero text-center"<?= $heroStyle ?>>
      <div class="container">
        <h1 class="mb-4">Discover the Wonders of<br class="d-none d-md-inline"> the Natural World</h1>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="booking.php" class="btn btn-outline-white">Book a ticket</a>
          <a href="membership.php" class="btn btn-teal">Become member</a>
        </div>
      </div>
    </section>

    <section class="container py-5 my-lg-4" aria-labelledby="explore-heading">
      <h2 id="explore-heading" class="section-heading mb-5">Explore Our Zoo</h2>
      <div class="row g-4">
        <?php foreach ($explore as [$label, $img, $alt, $text, $href, $btn]): ?>
          <div class="col-md-4 d-flex flex-column">
            <h3 class="explore-label text-center mb-3"><?= $label ?></h3>
            <div class="card-rza flex-fill d-flex flex-column text-center">
              <div class="ratio ratio-4x3"><img src="images/<?= $img ?>" alt="<?= $alt ?>" class="img-cover"></div>
              <div class="p-3 pb-4 d-flex flex-column flex-fill">
                <p class="explore-text mb-4"><?= $text ?></p>
                <a href="<?= $href ?>" class="btn btn-teal align-self-center mt-auto px-5"><?= $btn ?></a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

  </main>

<?php require_once 'footer.php'; ?>
