// script.js
document.addEventListener("DOMContentLoaded", () => {
  console.log("SmartCulator loaded successfully!");
});
function appendValue(val) {
  document.getElementById("calc-display").value += val;
}

function clearDisplay() {
  document.getElementById("calc-display").value = "";
}

function calculate() {
  try {
    document.getElementById("calc-display").value = eval(document.getElementById("calc-display").value);
  } catch {
    document.getElementById("calc-display").value = "Error";
  }
}
function calculateAge() {
  const dob = new Date(document.getElementById("dob").value);
  const today = new Date();

  if (!dob || isNaN(dob.getTime())) {
    document.getElementById("age-result").textContent = "Please select a valid date.";
    return;
  }

  let age = today.getFullYear() - dob.getFullYear();
  const m = today.getMonth() - dob.getMonth();

  if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
    age--;
  }

  document.getElementById("age-result").textContent = `You are ${age} years old.`;
}

function calculateEMI() {
  const principal = parseFloat(document.getElementById("loanAmount").value);
  const annualRate = parseFloat(document.getElementById("interestRate").value);
  const tenure = parseFloat(document.getElementById("loanTenure").value);

  if (isNaN(principal) || isNaN(annualRate) || isNaN(tenure) || principal <= 0 || annualRate < 0 || tenure <= 0) {
    document.getElementById("emi-result").textContent = "Please enter valid loan details.";
    return;
  }

  const monthlyRate = annualRate / 12 / 100;
  const emi = (principal * monthlyRate * Math.pow(1 + monthlyRate, tenure)) / (Math.pow(1 + monthlyRate, tenure) - 1);
  
  document.getElementById("emi-result").textContent = `Monthly EMI: ₹${emi.toFixed(2)}`;
}

function calculateGST() {
  const amount = parseFloat(document.getElementById("gstAmount").value);
  const gstRate = parseFloat(document.getElementById("gstRate").value);

  if (isNaN(amount) || isNaN(gstRate) || amount < 0 || gstRate < 0) {
    document.getElementById("gst-result").textContent = "Please enter valid values.";
    return;
  }

  const gstAmount = (amount * gstRate) / 100;
  const total = amount + gstAmount;

  document.getElementById("gst-result").textContent = 
    `GST Amount: ₹${gstAmount.toFixed(2)} | Total Amount: ₹${total.toFixed(2)}`;
}
