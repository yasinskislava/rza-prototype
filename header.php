<?php
/* =========================================================
   RZA – HEADER
   ---------------------------------------------------------

   Before including this file a page can set:
     $pageTitle     – text for the <title> tag
     $currentPage   – file name, used to underline the nav link
     $overlayHeader – true on the home page so the navbar
                      floats over the hero photo
   ========================================================= */
$pageTitle     = $pageTitle     ?? 'Riget Zoo Adventures';
$currentPage   = $currentPage   ?? basename($_SERVER['PHP_SELF']);
$overlayHeader = $overlayHeader ?? false;

$navLinks = [
  'animals.php'    => 'Animals',
  'hotel.php'      => 'Accommodation',
  'education.php'  => 'Education',
  'membership.php' => 'Support Us',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Riget Zoo Adventures – zoo visits, nearby hotel stays and educational visits.">
  <title><?= htmlspecialchars($pageTitle) ?> | Riget Zoo Adventures</title>

  <link href="https://fonts.googleapis.com/css2?family=Indie+Flower&family=Figtree:wght@400;500;600&family=Fredoka:wght@500;600&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="./css/style.css" rel="stylesheet">
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <header class="site-header<?= $overlayHeader ? ' header-overlay' : '' ?>">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-dark navbar-rza" aria-label="Main navigation">
        <a class="navbar-brand" href="index.php">Riget Zoo Adventures</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav mx-auto">
            <?php foreach ($navLinks as $href => $label): ?>
              <?php $isActive = ($href === $currentPage); ?>
              <li class="nav-item">
                <a class="nav-link<?= $isActive ? ' active' : '' ?>" href="<?= $href ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= $label ?></a>
              </li>
            <?php endforeach; ?>
          </ul>
          <div class="d-flex gap-3 py-2 py-lg-0">
            <a class="btn btn-teal" href="register.php">Sign Up</a>
            <a class="btn btn-teal" href="login.php">Log In</a>
          </div>
        </div>
      </nav>
    </div>
  </header>
