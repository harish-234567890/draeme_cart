/* ===== MAIN.JS ===== */

// ===== NAVBAR TOGGLE (for mobile) =====
document.addEventListener("DOMContentLoaded", () => {
  const nav = document.querySelector("header nav");
  const toggleBtn = document.createElement("button");
  toggleBtn.textContent = "☰";
  toggleBtn.className = "nav-toggle";
  document.querySelector("header").prepend(toggleBtn);

  toggleBtn.addEventListener("click", () => {
    nav.classList.toggle("show");
  });
});

// ===== FORM VALIDATION =====
function validateForm(formId) {
  const form = document.getElementById(formId);

  if (!form) return;

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    let valid = true;

    const inputs = form.querySelectorAll("input, textarea, select");
    inputs.forEach((input) => {
      if (input.hasAttribute("required") && !input.value.trim()) {
        input.style.border = "2px solid red";
        valid = false;
      } else {
        input.style.border = "1px solid #ccc";
      }
    });

    if (!valid) {
      alert("⚠️ Please fill all required fields!");
      return;
    }

    alert("✅ Form submitted successfully!");
    form.reset();
  });
}

// Apply to forms
validateForm("contactForm");
validateForm("loginForm");
validateForm("registerForm");

// ===== PROPERTY SEARCH / FILTER =====
function propertyFilter() {
  const searchBox = document.getElementById("propertySearch");
  const propertyCards = document.querySelectorAll(".property-card");

  if (!searchBox) return;

  searchBox.addEventListener("keyup", () => {
    const query = searchBox.value.toLowerCase();

    propertyCards.forEach((card) => {
      const text = card.textContent.toLowerCase();
      card.style.display = text.includes(query) ? "block" : "none";
    });
  });
}

propertyFilter();
