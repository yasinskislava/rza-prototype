/* =========================================================
   RZA – SHARED SCRIPT (prototype only)
   ---------------------------------------------------------
   Linked at the bottom of every page. It does two things:
     1. Accessibility toolbar (text size + high contrast),
        remembered between pages with localStorage.
     2. Turns on Bootstrap's built-in form validation styles.
   No real data is saved – a back end (e.g. PHP/Python + a
   database) would replace the "alert" placeholders later.
   ========================================================= */

document.addEventListener("DOMContentLoaded", function () {

  /* ---------- 1. ACCESSIBILITY TOOLBAR ---------- */

  const body = document.body;
  const textBtn = document.getElementById("toggleTextSize");
  const contrastBtn = document.getElementById("toggleContrast");

  // Re-apply the user's saved choices when a new page loads
  if (localStorage.getItem("rza-large-text") === "on") {
    body.classList.add("large-text");
  }
  if (localStorage.getItem("rza-high-contrast") === "on") {
    body.classList.add("high-contrast");
  }

  // Helper: toggle a class on <body>, save the choice,
  // and update aria-pressed so screen readers announce the state
  function toggleSetting(button, className, storageKey) {
    if (!button) return; // page may not have the toolbar
    button.setAttribute("aria-pressed", body.classList.contains(className));

    button.addEventListener("click", function () {
      const isOn = body.classList.toggle(className);
      localStorage.setItem(storageKey, isOn ? "on" : "off");
      button.setAttribute("aria-pressed", isOn);
    });
  }

  toggleSetting(textBtn, "large-text", "rza-large-text");
  toggleSetting(contrastBtn, "high-contrast", "rza-high-contrast");


  /* ---------- 2. FORM VALIDATION ----------
     Any <form class="needs-validation" novalidate> gets
     Bootstrap's red/green feedback when submitted. */

  const forms = document.querySelectorAll(".needs-validation");

  forms.forEach(function (form) {
    form.addEventListener("submit", function (event) {
      // Always stop the real submit – this is a prototype
      event.preventDefault();

      if (form.checkValidity()) {
        // PLACEHOLDER: in the final build, send data to the server here
        alert("Prototype: form is valid. In the real system this would be saved.");
      }

      form.classList.add("was-validated");
    });
  });

});
