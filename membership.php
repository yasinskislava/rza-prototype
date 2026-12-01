<?php
$pageTitle   = 'Support Us';
$currentPage = 'membership.php';
require_once 'header.php';

$plans = [
  ['Adult explorer',  99, ['For one adult explorer', 'Zoo visits throughout the year', 'Support our animal care'],   'Join as an adult',   false],
  ['Junior explorer', 99, ['For one young animal lover', 'A year of wildlife discovery', 'Visit with an accompanying adult'], 'Join as a junior', true],
  ['Gift membership', 99, ['A year of memories to give', 'For one named explorer', 'A thoughtful gift for a zoo lover'],     'Give a membership', false],
];
?>

  <main id="main-content" class="container py-5 mt-lg-4">
    <div class="page-intro">
      <span class="eyebrow">Membership</span>
      <h1>A year of wild adventures</h1>
      <p>Become a member and keep your curiosity growing. Choose a membership and make the zoo part of your year.</p>
    </div>

    <div class="row g-4 price-row mb-5">
      <?php foreach ($plans as [$name, $price, $features, $btn, $featured]): ?>
        <div class="col-md-4">
          <div class="card-price h-100 d-flex flex-column<?= $featured ? ' featured' : '' ?>">
            <h2 class="mb-4"><?= $name ?></h2>
            <p class="price mb-3">£<?= $price ?></p>
            <p class="fs-5 mb-3">annual membership</p>
            <ul class="mb-4">
              <?php foreach ($features as $f): ?>
                <li><i class="bi bi-check-lg" aria-hidden="true"></i><?= $f ?></li>
              <?php endforeach; ?>
            </ul>
            <a href="register.php" class="btn btn-teal w-100"><?= $btn ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <section class="panel-navy text-center px-4 py-5 p-lg-5" aria-labelledby="donate-heading">
      <i class="bi bi-balloon-heart display-5" style="color: var(--rza-green);" aria-hidden="true"></i>
      <h2 id="donate-heading" class="display-6 my-4">Make a difference for wildlife</h2>
      <p class="fs-4 mx-auto mb-4" style="max-width: 46rem;">Every visit begins with a love of the natural world. Your donation helps us care for our animals, create enriching habitats and inspire the next generation to care for wildlife too.</p>
      <p class="fs-5 mx-auto mb-4" style="max-width: 46rem;">Whether you become a member or give a little today, you can be part of our zoo's story. Thank you for helping nature thrive.</p>
      <a href="#" class="btn btn-teal btn-wide">Donate today</a>
    </section>
  </main>

<?php require_once 'footer.php'; ?>
