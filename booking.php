<?php
$pageTitle   = 'Book';
$currentPage = 'booking.php';
require_once 'header.php';


$selected = (($_GET['type'] ?? '') === 'hotel') ? 'hotel' : 'zoo';


$choices = [
  ['zoo',   'zoo-day.jpg',     'A day at the zoo',    'Meet amazing animals, explore naturalistic habitats and spend a wonderful day together.', 'Selected for your adventure', 'Continue with a zoo visit'],
  ['hotel', 'room-double.jpg', 'A nearby hotel stay', 'Relax at a recommended partner hotel nearby and turn your visit into a family getaway.',     'Choose a nearby stay',       'Continue with a hotel stay'],
];
?>

  <main id="main-content" class="container py-5 mt-lg-4">
    <div class="page-intro">
      <span class="eyebrow">Let's make some memories</span>
      <h1>Choose your adventure</h1>
      <p>A day of discovery or a little longer away? Choose what you'd like to book to get started.</p>
    </div>

    <form action="booking-form.php" method="get">
      <fieldset>
        <legend class="visually-hidden">What would you like to book?</legend>
        <div class="row g-4 g-lg-5 mb-5">
          <?php foreach ($choices as [$value, $img, $title, $text, $note, $btnLabel]): ?>
            <div class="col-md-6">
              <input type="radio" class="btn-check" name="type" id="type-<?= $value ?>" value="<?= $value ?>"
                     data-button-label="<?= $btnLabel ?>"<?= $value === $selected ? ' checked' : '' ?>>
              <label class="choice-card" for="type-<?= $value ?>">
                <div class="ratio ratio-16x9"><img src="images/<?= $img ?>" alt="<?= $title ?>" class="img-cover"></div>
                <span class="d-block p-4">
                  <span class="d-flex justify-content-between align-items-center mb-3">
                    <span class="choice-title"><?= $title ?></span>
                    <span class="choice-dot" aria-hidden="true"></span>
                  </span>
                  <span class="choice-text d-block mb-3"><?= $text ?></span>
                  <span class="choice-note"><?= $note ?></span>
                </span>
              </label>
            </div>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <div class="text-center">
        <button type="submit" class="btn btn-teal w-100" style="max-width: 34rem;" id="choiceSubmit">
          <?= $selected === 'hotel' ? 'Continue with a hotel stay' : 'Continue with a zoo visit' ?>
        </button>
        <p class="fs-5 mt-3 mb-0">Choose your date and add your details on the next step. You'll be able to<br class="d-none d-md-inline"> review everything before paying.</p>
      </div>
    </form>
  </main>

<?php require_once 'footer.php'; ?>
