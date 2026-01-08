document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("issueForm");

  // Helper functions 🔹
  function showError(inputId, message) {
    const errorDiv = document.getElementById(inputId + "-error");
    const inputField = document.getElementById(inputId);
    if (errorDiv) {
      errorDiv.textContent = message;
      inputField.classList.add("error-border");
    }
  }

  function clearError(inputId) {
    const errorDiv = document.getElementById(inputId + "-error");
    const inputField = document.getElementById(inputId);
    if (errorDiv) {
      errorDiv.textContent = "";
      inputField.classList.remove("error-border");
    }
  }

  // Patterns
  const namePattern = /^[A-Za-z\s]+$/;
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const mobilePattern = /^[6-9]\d{9}$/; // ✅ 10 digits starting from 6–9

  // Validation functions 🔹
  function validateUserId() {
    const value = document.getElementById("userid").value.trim();
    if (value === "") showError("userid", "⚠️ User ID is required");
    else if (isNaN(value)) showError("userid", "❌ User ID must be a number");
    else clearError("userid");
  }

  function validateBookId() {
    const value = document.getElementById("bookid").value.trim();
    if (value === "") showError("bookid", "⚠️ Book ID is required");
    else if (isNaN(value)) showError("bookid", "❌ Book ID must be a number");
    else clearError("bookid");
  }

  function validateUserName() {
    const value = document.getElementById("username").value.trim();
    if (value === "") showError("username", "⚠️ User Name is required");
    else if (!namePattern.test(value))
      showError("username", "❌ User Name must contain only letters");
    else clearError("username");
  }

  function validateBookName() {
    const value = document.getElementById("bookname").value.trim();
    if (value === "") showError("bookname", "⚠️ Book Name is required");
    else if (!namePattern.test(value))
      showError("bookname", "❌ Book Name must contain only letters");
    else clearError("bookname");
  }

  function validateAuthor() {
    const value = document.getElementById("author").value.trim();
    if (value && !namePattern.test(value))
      showError("author", "❌ Author Name must contain only letters");
    else clearError("author");
  }

  function validateEmail() {
    const value = document.getElementById("userEmail").value.trim();
    if (value === "") showError("userEmail", "⚠️ Email is required");
    else if (!emailPattern.test(value))
      showError("userEmail", "❌ Invalid email format");
    else clearError("userEmail");
  }

  // ✅ New Mobile Number Validation
  function validateMobile() {
    const value = document.getElementById("mobileno").value.trim();
    if (value === "") showError("mobileno", "⚠️ Mobile number is required");
    else if (!mobilePattern.test(value))
      showError("mobileno", "❌ Invalid number. Must be 10 digits starting from 6–9");
    else clearError("mobileno");
  }

  function validateDates() {
    const issue = new Date(document.getElementById("issuedate").value);
    const ret = new Date(document.getElementById("returndate").value);
    if (ret && issue && ret <= issue)
      alert("⚠️ Return date must be after issue date!");
  }

  // 🔸 Add blur event listeners
  document.getElementById("userid").addEventListener("blur", validateUserId);
  document.getElementById("bookid").addEventListener("blur", validateBookId);
  document.getElementById("username").addEventListener("blur", validateUserName);
  document.getElementById("bookname").addEventListener("blur", validateBookName);
  document.getElementById("author").addEventListener("blur", validateAuthor);
  document.getElementById("userEmail").addEventListener("blur", validateEmail);
  document.getElementById("mobileno").addEventListener("blur", validateMobile); // ✅ New
  document.getElementById("returndate").addEventListener("blur", validateDates);

  // 🔸 On Form Submit
  form.addEventListener("submit", function (e) {
    e.preventDefault();

    validateUserId();
    validateUserName();
    validateEmail();
    validateMobile(); // ✅ Validate here too
    validateBookId();
    validateBookName();
    validateAuthor();
    validateDates();

    // Check for errors
    const errors = document.querySelectorAll(".error-msg");
    let hasError = false;
    errors.forEach((err) => {
      if (err.textContent.trim() !== "") hasError = true;
    });

    if (hasError) {
      alert("⚠️ Please fix all highlighted errors before submitting!");
      return false;
    }

    // ✅ Success Message
    const again = confirm("✅ Form submitted successfully!\n\nDo you want to fill again?");
    if (again) form.reset();
    else window.location.href = "C:\\Users\\USER\\Desktop\\WTP\\1_webpage.html";
  });
});
