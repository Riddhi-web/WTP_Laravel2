// ====================== PAGE LOAD EVENT ======================
function pageLoaded() {
  const date = new Date().toLocaleString();
  console.log("✅ Library Book Issue Form page loaded successfully at:", date);

  Swal.fire({
    title: "📚 Welcome!",
    text: "Library Book Issue Form Loaded Successfully.\nLoaded on: " + date,
    icon: "info",
    confirmButtonText: "Start Filling Form"
  });
}

// ====================== MAIN SCRIPT ======================
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("issueForm");
  const submitBtn = document.getElementById("submitBtn");
  const inputs = form.querySelectorAll("input, select, textarea");

  // ---------- Mouse Events ----------
  form.onmouseover = () => console.log("🖱️ Mouse Over the Form");
  form.onmouseout = () => console.log("🖱️ Mouse Out of the Form");
  form.onmousedown = () => console.log("🖱️ Mouse Button Pressed Down");
  form.onmouseup = () => console.log("🖱️ Mouse Button Released");
  form.onmousemove = () => {}; // can track if needed
  submitBtn.onclick = () => console.log("✅ Submit Button Clicked");
  submitBtn.ondblclick = () => Swal.fire("🖱️ Double Click!", "You double-clicked the Submit button.", "info");

  // ---------- Keyboard Events ----------
  form.onkeydown = (e) => console.log(`⬇️ Key Down: ${e.key}`);
  form.onkeyup = (e) => console.log(`⬆️ Key Up: ${e.key}`);
  form.onkeypress = (e) => console.log(`⌨️ Key Pressed: ${e.key}`);

  // ---------- Focus / Blur / Change / Input ----------
  inputs.forEach(input => {
    input.onfocus = () => {
      input.style.backgroundColor = "#fff3e0";
      console.log(`🟡 Focused on: ${input.name || input.id}`);
    };
    input.onblur = () => {
      input.style.backgroundColor = "white";
      console.log(`⚪ Lost Focus from: ${input.name || input.id}`);
    };
    input.onchange = () => console.log(`🔄 Value Changed in: ${input.name}`);
    input.oninput = () => console.log(`⌨️ Typing in ${input.name}: ${input.value}`);
  });

  // ---------- Form Submit Validation ----------
  form.addEventListener("submit", function (e) {
    e.preventDefault(); // prevent default submit

    const userId = document.getElementById("userid").value.trim();
    const userName = document.getElementById("username").value.trim();
    const userEmail = document.getElementById("userEmail").value.trim();
    const bookId = document.getElementById("bookid").value.trim();
    const bookName = document.getElementById("bookname").value.trim();
    const author = document.getElementById("author").value.trim();
    const category = document.getElementById("category").value;
    const issueDate = document.getElementById("issuedate").value;
    const returnDate = document.getElementById("returndate").value;

    const namePattern = /^[A-Za-z\s]+$/;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Empty field check
    if (
      userId === "" || userName === "" || userEmail === "" ||
      bookId === "" || bookName === "" || category === "" ||
      issueDate === "" || returnDate === ""
    ) {
      Swal.fire({
        title: "⚠️ Missing Information",
        text: "Please fill in all required fields before submitting.",
        icon: "warning",
      });
      return false;
    }

    // ID Validation
    if (isNaN(userId) || isNaN(bookId)) {
      Swal.fire({
        title: "Invalid ID",
        text: "User ID and Book ID must be numbers only.",
        icon: "error",
      });
      return false;
    }

    // Name Validation
    if (!namePattern.test(userName)) {
      Swal.fire({
        title: "Invalid User Name",
        text: "User Name must contain only letters and spaces.",
        icon: "error",
      });
      return false;
    }

    if (!namePattern.test(bookName)) {
      Swal.fire({
        title: "Invalid Book Name",
        text: "Book Name must contain only letters and spaces.",
        icon: "error",
      });
      return false;
    }

    if (author && !namePattern.test(author)) {
      Swal.fire({
        title: "Invalid Author Name",
        text: "Author Name must contain only letters and spaces.",
        icon: "error",
      });
      return false;
    }

    // Email Validation
    if (!emailPattern.test(userEmail)) {
      Swal.fire({
        title: "Invalid Email",
        text: "Please enter a valid email address.",
        icon: "error",
      });
      return false;
    }

    // Date Validation
    const issue = new Date(issueDate);
    const ret = new Date(returnDate);
    if (ret <= issue) {
      Swal.fire({
        title: "Invalid Dates",
        text: "Return date must be after the issue date.",
        icon: "error",
      });
      return false;
    }

    // Success Alert
    Swal.fire({
      title: "✅ Success!",
      text: "Book issue form submitted successfully!",
      icon: "success",
      confirmButtonText: "OK",
    }).then(() => form.reset());
  });

  // ---------- Window Events ----------
  window.onresize = () => console.log("📏 Window resized");
  window.onscroll = () => console.log("🖱️ Page scrolled");
  window.onbeforeunload = () => {
    console.log("⚠️ User is leaving the page");
    return "Are you sure you want to leave this page?";
  };
  window.onerror = (msg, src, line, col) => {
    console.error("❌ Error occurred:", msg, "at line:", line);
  };
});
