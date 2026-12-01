<?php
$type  = (($_GET['type'] ?? '') === 'hotel') ? 'hotel' : 'zoo';
$rooms = ['double' => 'Cosy double', 'family' => 'Family room', 'twin' => 'Twin room'];
$room  = array_key_exists($_GET['room'] ?? '', $rooms) ? $_GET['room'] : '';

$pageTitle   = $type === 'hotel' ? 'Plan your hotel stay' : 'Plan your zoo visit';
$currentPage = 'booking.php';
require_once 'header.php';
?>

  <main id="main-content" class="container py-5 mt-lg-4">
    <div class="panel-white px-4 py-5 p-lg-5">
      <div class="page-intro mb-5">
        <h1><?= $pageTitle ?></h1>
        <p>
          <?= $type === 'hotel'
            ? 'A restful night close to the zoo. Tell us who\'s staying and when.'
            : 'A wonderful day starts here. Tell us who\'s coming and when you\'d like to explore.' ?>
        </p>
      </div>

      <form class="needs-validation form-rza pb-lg-5" novalidate>
        <div class="mb-4">
          <label for="bookName" class="form-label">Full name</label>
          <div class="field-icon">
            <input type="text" class="form-control" id="bookName" autocomplete="name" placeholder="Enter the lead visitor's name" required>
            <i class="bi bi-person" aria-hidden="true"></i>
            <div class="invalid-feedback">Enter your name.</div>
          </div>
        </div>
        <div class="mb-4">
          <label for="bookEmail" class="form-label">Email address</label>
          <div class="field-icon">
            <input type="email" class="form-control" id="bookEmail" autocomplete="email" placeholder="Where should we send your booking?" required>
            <i class="bi bi-envelope" aria-hidden="true"></i>
            <div class="invalid-feedback">Enter a valid email address.</div>
          </div>
        </div>

        <?php if ($type === 'hotel'): ?>
          <div class="mb-4">
            <label for="roomType" class="form-label">Room</label>
            <select class="form-select" id="roomType" required>
              <option value="">Select a room</option>
              <?php foreach ($rooms as $key => $label): ?>
                <option value="<?= $key ?>"<?= $key === $room ? ' selected' : '' ?>><?= $label ?> – £99 per night</option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Choose a room.</div>
          </div>
          <div class="mb-4">
            <label for="checkIn" class="form-label">Check-in date</label>
            <input type="date" class="form-control" id="checkIn" required>
            <div class="invalid-feedback">Choose a check-in date.</div>
          </div>
          <div class="mb-5">
            <label for="checkOut" class="form-label">Check-out date</label>
            <input type="date" class="form-control" id="checkOut" required>
            <div class="invalid-feedback">Choose a check-out date.</div>
          </div>
        <?php else: ?>
          <div class="mb-4">
            <label for="visitDate" class="form-label">Visit date</label>
            <input type="date" class="form-control" id="visitDate" aria-describedby="hoursHelp" required>
            <div id="hoursHelp" class="form-text mt-2">Open Daily: 10:00 - 17:00</div>
            <div class="invalid-feedback">Please choose a date.</div>
          </div>
          <div class="mb-5">
            <label for="visitors" class="form-label">Number of visitors</label>
            <select class="form-select" id="visitors" required>
              <option value="">Select the number of visitors</option>
              <?php for ($i = 1; $i <= 10; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?> <?= $i === 1 ? 'visitor' : 'visitors' ?></option>
              <?php endfor; ?>
            </select>
            <div class="invalid-feedback">Choose how many people are coming.</div>
          </div>
        <?php endif; ?>

        <p class="text-center mb-3">You'll review your tickets and booking details before making a payment.</p>
        <div class="text-center">
          <button type="submit" class="btn btn-teal btn-wide">Continue booking</button>
          <p class="fs-5 mt-3 mb-0"><a href="booking.php<?= $type === 'hotel' ? '?type=hotel' : '' ?>">Back to booking choices</a></p>
        </div>
      </form>
    </div>
  </main>

<?php require_once 'footer.php'; ?>
