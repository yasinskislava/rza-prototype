<?php
$pageTitle   = 'Accessibility';
$currentPage = 'accessibility.php';
require_once 'header.php';
?>

  <!-- ================= MAIN CONTENT ================= -->
  <main id="main-content">
    <!-- PAGE TITLE -->
    <div class="container mt-5 mb-4 text-center">
      <h1 class="section-title">Accessibility</h1>
      <p class="lead mb-0">We want everyone to be able to use this website and enjoy their visit.</p>
    </div>

    <div class="container mb-5">
      <div class="row g-4">

        <!-- WEBSITE FEATURES -->
        <div class="col-lg-6">
          <h2 class="h4">Using this website</h2>
          <ul>
            <li>Use the <strong>A+ Larger text</strong> and <strong>High contrast</strong> buttons at the top of any page. Your choice is remembered.</li>
            <li>Every page can be used with a keyboard only. Press <kbd>Tab</kbd> to move and <kbd>Enter</kbd> to select.</li>
            <li>A "Skip to main content" link appears when you first press <kbd>Tab</kbd>.</li>
            <li>Images have text descriptions for screen readers.</li>
            <li>The site works on phones, tablets and desktops, and when zoomed to 200%.</li>
          </ul>
        </div>

        <!-- PHYSICAL ACCESS – information cards -->
        <div class="col-lg-6">
          <h2 class="h4">At the zoo and hotel</h2>
          <!-- Bootstrap alert used as an information box -->
          <div class="alert alert-info" role="note">
            Carers of disabled visitors get a free ticket – select this when booking.
          </div>
          <ul class="list-group">
            <li class="list-group-item">Step-free routes around the whole safari trail</li>
            <li class="list-group-item">Wheelchairs and mobility scooters to borrow (book ahead)</li>
            <li class="list-group-item">Accessible hotel rooms with wet rooms</li>
            <li class="list-group-item">Quiet room and sensory maps available</li>
            <li class="list-group-item">Assistance dogs welcome in most areas</li>
          </ul>
        </div>

      </div>

      <!-- FEEDBACK – lets users report problems (required in an accessibility statement) -->
      <section class="mt-5" aria-labelledby="feedback-heading">
        <h2 id="feedback-heading" class="h4">Report a problem</h2>
        <p>If something on this site is hard to use, please tell us.</p>
        <form class="needs-validation col-lg-8 px-0" novalidate>
          <div class="mb-3">
            <label for="issuePage" class="form-label">Which page?</label>
            <input type="text" class="form-control" id="issuePage" required>
            <div class="invalid-feedback">Tell us which page.</div>
          </div>
          <div class="mb-3">
            <label for="issueDetail" class="form-label">What was the problem?</label>
            <textarea class="form-control" id="issueDetail" rows="4" required></textarea>
            <div class="invalid-feedback">Describe the problem.</div>
          </div>
          <button type="submit" class="btn btn-rza">Send feedback</button>
        </form>
      </section>
    </div>

  </main>

<?php require_once 'footer.php'; ?>