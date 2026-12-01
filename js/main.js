/* =========================================================
   RZA – SHARED SCRIPT (prototype only)
   ---------------------------------------------------------
   Linked at the bottom of every page. It does two things:
     1. Accessibility toolbar (text size + high contrast),
        remembered between pages with localStorage.
     2. Turns on Bootstrap's built-in form validation styles.
   ========================================================= */

document.addEventListener("DOMContentLoaded", function () {

  /* ---------- 1. ACCESSIBILITY TOOLBAR ---------- */

  const body = document.body;
  const textBtn = document.getElementById("toggleTextSize");
  const contrastBtn = document.getElementById("toggleContrast");

  if (localStorage.getItem("rza-large-text") === "on") {
    body.classList.add("large-text");
  }
  if (localStorage.getItem("rza-high-contrast") === "on") {
    body.classList.add("high-contrast");
  }

  function toggleSetting(button, className, storageKey) {
    if (!button) return; 
    button.setAttribute("aria-pressed", body.classList.contains(className));

    button.addEventListener("click", function () {
      const isOn = body.classList.toggle(className);
      localStorage.setItem(storageKey, isOn ? "on" : "off");
      button.setAttribute("aria-pressed", isOn);
    });
  }

  toggleSetting(textBtn, "large-text", "rza-large-text");
  toggleSetting(contrastBtn, "high-contrast", "rza-high-contrast");


  /* ---------- 2. FORM VALIDATION ---------- */
  const forms = document.querySelectorAll(".needs-validation");

  forms.forEach(function (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();

      if (form.checkValidity()) {
        alert("Prototype: form is valid. In the real system this would be saved.");
      }

      form.classList.add("was-validated");
    });
  });

  /* ---------- 3. PASSWORD MATCH (register page) ---------- */
  const password = document.getElementById("regPassword");
  const confirm = document.getElementById("confirmPassword");
  if (password && confirm) {
    function checkMatch() {
      // setCustomValidity("") = valid; any text = invalid
      confirm.setCustomValidity(confirm.value === password.value ? "" : "Passwords must match");
    }
    password.addEventListener("input", checkMatch);
    confirm.addEventListener("input", checkMatch);
  }


  /* ---------- 4. SHOW / HIDE PASSWORD (eye button) ---------- */
  document.querySelectorAll(".pw-toggle").forEach(function (button) {
    button.addEventListener("click", function () {
      const input = button.parentElement.querySelector("input");
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      button.setAttribute("aria-label", show ? "Hide password" : "Show password");
      button.querySelector("i").className = show ? "bi bi-eye" : "bi bi-eye-slash";
    });
  });


  /* ---------- 5. BOOKING CHOICE BUTTON TEXT ---------- */
  const choiceButton = document.getElementById("choiceSubmit");
  document.querySelectorAll("input[name='type'][data-button-label]").forEach(function (radio) {
    radio.addEventListener("change", function () {
      if (choiceButton) choiceButton.textContent = radio.dataset.buttonLabel;
    });
  });
});
