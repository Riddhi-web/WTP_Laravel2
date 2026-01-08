const display = document.getElementById("display");
const calc = document.getElementById("calc");

// ---------- CALCULATOR FUNCTIONS ----------
function appendValue(value) {
  display.value += value;
}

function clearDisplay() {
  display.value = "";
}

function backspace() {
  display.value = display.value.slice(0, -1);
}

function calculate() {
  document.getElementById("expression").value = display.value;
  document.getElementById("calcForm").submit();
}

// ---------- BUTTON CLICK EVENTS ----------
document.querySelectorAll(".keys button").forEach(btn => {
  btn.addEventListener("click", () => {
    const val = btn.innerText;

    if (val === "C") clearDisplay();
    else if (val === "←") backspace();
    else if (val === "=") calculate();
    else if (val === "×") appendValue("*");
    else if (val === "÷") appendValue("/");
    else appendValue(val);
  });
});

// ---------- KEYBOARD SUPPORT ----------
document.addEventListener("keydown", function (e) {

  const allowedKeys = "0123456789+-*/.";

  if (allowedKeys.includes(e.key)) {
    appendValue(e.key);
  }

  if (e.key === "Enter") {
    e.preventDefault();
    calculate();
  }

  if (e.key === "Backspace") {
    backspace();
  }

  if (e.key === "Escape") {
    clearDisplay();
  }
});

// ---------- AUTO FOCUS ----------
window.onload = () => {
  display.focus();
};
