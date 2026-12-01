<? require_once "header.php" ?>

  <!-- ================= MAIN CONTENT ================= -->
  <main id="main-content">
    <section class="page-header">
      <div class="container">
        <h1>Book zoo tickets</h1>
        <p class="lead mb-0">Choose your date and tickets. Members earn 10 points per ticket.</p>
      </div>
    </section>

    <div class="container mb-5">
      <div class="row g-4">
        <div class="col-lg-8">
          <form class="needs-validation" novalidate>
            <fieldset class="mb-4">
              <legend class="h5">1. Choose your visit date</legend>
              <label for="visitDate" class="form-label">Visit date</label>
              <input type="date" class="form-control" id="visitDate" required>
              <div class="invalid-feedback">Please choose a date.</div>
            </fieldset>

            <fieldset class="mb-4">
              <legend class="h5">2. Choose your tickets</legend>
              <div class="table-responsive">
                <table class="table align-middle">
                  <thead>
                    <tr>
                      <th scope="col">Ticket type</th>
                      <th scope="col">Price</th>
                      <th scope="col">Quantity</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Adult (16+)</td>
                      <td>£25.00</td>
                      <!-- min/max stop silly values; aria-label names the input for screen readers -->
                      <td><input type="number" class="form-control" id="adultQty" min="0" max="20" value="0" aria-label="Number of adult tickets"></td>
                    </tr>
                    <tr>
                      <td>Child (3–15)</td>
                      <td>£15.00</td>
                      <td><input type="number" class="form-control" id="childQty" min="0" max="20" value="0" aria-label="Number of child tickets"></td>
                    </tr>
                    <tr>
                      <td>Concession (student / 65+)</td>
                      <td>£18.00</td>
                      <td><input type="number" class="form-control" id="concessionQty" min="0" max="20" value="0" aria-label="Number of concession tickets"></td>
                    </tr>
                    <tr>
                      <td>Family (2 adults + 2 children)</td>
                      <td>£70.00</td>
                      <td><input type="number" class="form-control" id="familyQty" min="0" max="5" value="0" aria-label="Number of family tickets"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <p class="small text-muted">Under 3s go free. Carers of disabled visitors go free – select below.</p>

              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="carerTicket">
                <label class="form-check-label" for="carerTicket">I need a free carer ticket</label>
              </div>
            </fieldset>

            <button type="submit" class="btn btn-cta btn-lg">Continue to payment</button>
          </form>
        </div>

        <aside class="col-lg-4" aria-labelledby="summary-heading">
          <div class="card card-rza shadow-sm">
            <div class="card-body">
              <h2 id="summary-heading" class="h5">Your order</h2>
              <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item d-flex justify-content-between"><span>Tickets</span><span>0</span></li>
                <li class="list-group-item d-flex justify-content-between"><span>Total</span><strong>£0.00</strong></li>
                <li class="list-group-item d-flex justify-content-between"><span>Points to earn</span><span>0</span></li>
              </ul>
              <p class="small mb-0"><a href="login.php">Log in</a> to earn RZA Rewards points.</p>
            </div>
          </div>
        </aside>

      </div>
    </div>

  </main>

<? require_once "footer.php" ?>