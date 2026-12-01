<?php
$pageTitle   = 'My account';
$currentPage = 'account.php';
require_once 'header.php';
?>
  <!-- ================= MAIN CONTENT ================= -->
  <main id="main-content">
    <!-- PAGE TITLE with a personalised greeting -->
    <div class="container mt-5 mb-4 text-center">
      <h1 class="section-title">Hello, Alex</h1>
      <p class="lead mb-0">Manage your bookings and RZA Rewards.</p>
    </div>

    <div class="container mb-5">
      <div class="row g-4">

        <!-- LEFT: loyalty points summary -->
        <div class="col-lg-4">
          <div class="card card-rza shadow-sm text-center">
            <div class="card-body">
              <h2 class="h5">RZA Rewards</h2>
              <p class="points-badge mb-0">450</p>
              <p class="text-muted">points</p>

              <!-- Bootstrap progress bar showing progress to next reward.
                   aria-valuenow etc. let screen readers read the value. -->
              <p class="small mb-1">50 points to a free child ticket</p>
              <div class="progress mb-3" role="progressbar" aria-label="Progress to next reward"
                   aria-valuenow="90" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar bg-success" style="width: 90%"></div>
              </div>

              <a href="#rewards" class="btn btn-rza btn-sm">View rewards</a>
            </div>
          </div>
        </div>

        <!-- RIGHT: bookings table -->
        <div class="col-lg-8">
          <h2 class="h4">My bookings</h2>
          <div class="table-responsive">
            <!-- <caption> describes the table for screen readers -->
            <table class="table table-striped align-middle">
              <caption class="visually-hidden">Your upcoming zoo and hotel bookings</caption>
              <thead>
                <tr>
                  <th scope="col">Ref</th>
                  <th scope="col">Type</th>
                  <th scope="col">Date(s)</th>
                  <th scope="col">Details</th>
                  <th scope="col">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>ZT-10421</td>
                  <td><span class="badge bg-success">Zoo</span></td>
                  <td>14 Dec 2026</td>
                  <td>2 adults, 1 child</td>
                  <td>
                    <!-- btn-group keeps the action buttons together -->
                    <div class="btn-group btn-group-sm">
                      <a href="booking-form.php?type=zoo" class="btn btn-outline-dark">Amend</a>
                      <button type="button" class="btn btn-outline-danger">Cancel</button>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>HT-20877</td>
                  <td><span class="badge bg-primary">Hotel</span></td>
                  <td>13–14 Dec 2026</td>
                  <td>Family Room, 1 night</td>
                  <td>
                    <div class="btn-group btn-group-sm">
                      <a href="booking-form.php?type=hotel&amp;room=family" class="btn btn-outline-dark">Amend</a>
                      <button type="button" class="btn btn-outline-danger">Cancel</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- REWARDS: cards for things points can be swapped for -->
      <section id="rewards" class="mt-5" aria-labelledby="rewards-heading">
        <h2 id="rewards-heading" class="h4">Redeem your points</h2>
        <div class="row g-3">
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h6">10% off zoo tickets</h3>
                <p class="small text-muted">200 points</p>
                <button type="button" class="btn btn-rza btn-sm">Redeem</button>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h6">Free child ticket</h3>
                <p class="small text-muted">500 points</p>
                <!-- Disabled because the user doesn't have enough points yet -->
                <button type="button" class="btn btn-secondary btn-sm" disabled>Need 50 more</button>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h6">Hotel room upgrade</h3>
                <p class="small text-muted">1000 points</p>
                <button type="button" class="btn btn-secondary btn-sm" disabled>Need 550 more</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ACCOUNT DETAILS: uses a Bootstrap accordion so it stays tidy -->
      <section class="mt-5" aria-labelledby="details-heading">
        <h2 id="details-heading" class="h4">Account settings</h2>
        <div class="accordion" id="settingsAccordion">
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#personalDetails" aria-expanded="false" aria-controls="personalDetails">
                Personal details
              </button>
            </h3>
            <div id="personalDetails" class="accordion-collapse collapse" data-bs-parent="#settingsAccordion">
              <div class="accordion-body">
                <!-- Pre-filled with the user's current details -->
                <form class="needs-validation" novalidate>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label for="accEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="accEmail" value="alex@example.com" required>
                      <div class="invalid-feedback">Enter a valid email.</div>
                    </div>
                    <div class="col-md-6">
                      <label for="accPhone" class="form-label">Phone</label>
                      <input type="tel" class="form-control" id="accPhone" value="07700 900123">
                    </div>
                    <div class="col-12">
                      <button type="submit" class="btn btn-rza">Save changes</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>

    </div>

  </main>

<?php require_once 'footer.php'; ?>