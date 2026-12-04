<?php
$pageTitle   = 'Education';
$currentPage = 'education.php';
require_once 'header.php';

$test = <<<EOD
  multi
  line
EOD;
?>

  <main id="main-content" class="container py-5 mt-lg-4">
    <div class="page-intro">
      <span class="eyebrow">Education</span>
      <h1>Learning comes to life</h1>
      <p>Bring the natural world into your classroom with curriculum-aligned workshops and interactive learning.</p>
    </div>

    <section class="panel-navy p-4 p-lg-5" aria-label="Education services">
      <div class="row g-4 g-lg-5 align-items-center mb-5">
        <div class="col-md-6"><div class="ratio ratio-1x1 img-round"><img src="images/education.jpg" alt="Children writing about a seedling" class="img-cover"></div></div>
        <div class="col-md-6">
          <span class="eyebrow">For schools &amp; groups</span>
          <h2 class="display-6 mb-4">Big discoveries for little explorers</h2>
          <p class="fs-4">Make your next school trip an adventure. Our curriculum-aligned workshops help pupils explore habitats, animal adaptations and the connections that keep nature in balance.</p>
          <p class="fs-5 mb-4">Tell us about your group and learning goals. We'll help you plan a day full of questions and discoveries.</p>
          <a href="#visit-form" class="btn btn-teal w-100">Enquire about a school visit</a>
        </div>
      </div>
      <div class="row g-4 g-lg-5 align-items-center">
        <!-- order-md-* puts the image on the right on desktop -->
        <div class="col-md-6 order-md-2"><div class="ratio ratio-1x1 img-round"><img src="images/education-2.jpg" alt="Pupils and a teacher studying leaves outdoors" class="img-cover"></div></div>
        <div class="col-md-6 order-md-1">
          <span class="eyebrow">Before &amp; after your visit</span>
          <h2 class="display-6 mb-4">Keep the curiosity growing</h2>
          <p class="fs-4">Take learning beyond the zoo gates. Explore animal fact sheets, habitat activities and ideas for interactive learning at school or at home.</p>
          <p class="fs-5 mb-4">Prepare young explorers for their visit, then revisit their favourite discoveries with activities to share together.</p>
          <a href="#resources" class="btn btn-teal w-100">Get learning resources</a>
        </div>
      </div>
    </section>

    <section id="resources" class="panel-white p-4 p-lg-5 mt-5" aria-labelledby="resources-heading">
      <h2 id="resources-heading" class="display-6 text-center mb-4">Learning resources</h2>
      <div class="row g-3">
        <?php
        $resources = [
          ['KS1', 'Animal habitats colouring pack'],
          ['KS1', 'Zoo trail I-spy sheet'],
          ['KS2', 'Food chains worksheet'],
          ['KS2', 'Endangered species fact files'],
          ['KS3 / KS4', 'Adaptation and evolution investigation'],
          ['KS3 / KS4', 'Conservation data analysis task'],
        ];
        foreach ($resources as [$stage, $title]): ?>
          <div class="col-md-6">
            <a href="#" class="info-box d-flex align-items-center gap-3 text-start text-decoration-none p-3">
              <i class="bi bi-file-earmark-pdf fs-2 text-navy" aria-hidden="true"></i>
              <span><span class="d-block small fw-semibold text-navy"><?= $stage ?></span><span class="fs-5 text-ink"><?= $title ?> (PDF)</span></span>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="visit-form" class="panel-white p-4 p-lg-5 mt-5" aria-labelledby="visit-heading">
      <h2 id="visit-heading" class="display-6 text-center mb-4">Enquire about a school visit</h2>
      <form class="needs-validation form-rza" novalidate>
        <div class="mb-4">
          <label for="schoolName" class="form-label">School name</label>
          <div class="field-icon">
            <input type="text" class="form-control" id="schoolName" placeholder="Enter your school name" required>
            <i class="bi bi-building" aria-hidden="true"></i>
            <div class="invalid-feedback">Enter the school name.</div>
          </div>
        </div>
        <div class="mb-4">
          <label for="contactEmail" class="form-label">Email address</label>
          <div class="field-icon">
            <input type="email" class="form-control" id="contactEmail" placeholder="you@school.org" required>
            <i class="bi bi-envelope" aria-hidden="true"></i>
            <div class="invalid-feedback">Enter a valid email address.</div>
          </div>
        </div>
        <div class="mb-4">
          <label for="pupilCount" class="form-label">Number of pupils</label>
          <div class="field-icon">
            <input type="number" class="form-control" id="pupilCount" min="1" max="200" placeholder="Between 1 and 200" required>
            <i class="bi bi-people" aria-hidden="true"></i>
            <div class="invalid-feedback">Between 1 and 200 pupils.</div>
          </div>
        </div>
        <div class="mb-5">
          <label for="visitDateEdu" class="form-label">Preferred date</label>
          <input type="date" class="form-control" id="visitDateEdu" placeholder="dd/mm/yyyy" required>
          <div class="invalid-feedback">Choose a date.</div>
        </div>
        <div class="text-center">
          <button type="submit" class="btn btn-teal btn-wide">Send enquiry</button>
        </div>
      </form>
    </section>
  </main>

<?php require_once 'footer.php'; ?>
