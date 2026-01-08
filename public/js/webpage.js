// 1_webpage_js.js

// ============ Mouse Events ============

// a) Click
document.addEventListener("click", () => {
  console.log("Mouse clicked on the page");
});

// b) Double-click
document.addEventListener("dblclick", () => {
  console.log("Mouse double-click detected");
});

// c) Mouse Over / d) Mouse Out
const navLinks = document.querySelectorAll("nav a");
navLinks.forEach(link => {
  link.addEventListener("mouseover", () => {
    link.style.backgroundColor = "orange";
    link.style.color = "white";
  });
  link.addEventListener("mouseout", () => {
    link.style.backgroundColor = "";
    link.style.color = "";
  });
});

// e) Mouse Down / f) Mouse Up
document.addEventListener("mousedown", () => console.log("Mouse button pressed"));
document.addEventListener("mouseup", () => console.log("Mouse button released"));

// g) Mouse Move
document.addEventListener("mousemove", e => {
  const footer = document.querySelector(".footer");
  footer.textContent = `Mouse Position: X=${e.clientX}, Y=${e.clientY}`;
});

// ============ Keyboard Events ============
document.addEventListener("keydown", e => {
  console.log(`Key Down: ${e.key}`);
});

document.addEventListener("keyup", e => {
  console.log(`Key Up: ${e.key}`);
});

document.addEventListener("keypress", e => {
  console.log(`Key Press: ${e.key}`);
});

// ============ Window & Document Events ============
window.addEventListener("load", () => {
  console.log("Page loaded successfully");
  alert("Welcome to GMCA Website!");
});

window.addEventListener("resize", () => {
  console.log("Window resized");
});

window.addEventListener("scroll", () => {
  console.log("Page is being scrolled");
});

window.addEventListener("beforeunload", () => {
  return "Do you really want to leave?";
});

window.addEventListener("error", e => {
  console.error("Error occurred:", e.message);
});
