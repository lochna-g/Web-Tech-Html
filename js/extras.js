/* Task 4, part 2 – two further functions (each > 10 lines), both used by the demo section in extras-snippet.html */

/* ---------- Function 1: discount code ----------
   Checks a code and returns the new price. Example: applyDiscountCode(100, "WELCOME20") -> 80 */
var DISCOUNT_CODES = { "WELCOME20": 20, "SNEAK10": 10, "HYPE5": 5 };   // code -> percent

function applyDiscountCode(price, code) {
  var result = { valid: false, percent: 0, newPrice: price, message: "" };
  var cleanCode = String(code).trim().toUpperCase();

  if (isNaN(price) || price < 0) {
    result.message = "Please enter a valid price first.";
    return result;
  }
  if (cleanCode === "") {
    result.message = "Please enter a discount code.";
    return result;
  }
  if (!DISCOUNT_CODES.hasOwnProperty(cleanCode)) {
    result.message = "Code \"" + cleanCode + "\" is not valid.";
    return result;
  }
  result.valid = true;
  result.percent = DISCOUNT_CODES[cleanCode];
  result.newPrice = Math.round(price * (1 - result.percent / 100) * 100) / 100;
  result.message = result.percent + "% discount applied. You save \u20AC " + (price - result.newPrice).toFixed(2) + ".";
  return result;
}

/* ---------- Function 2: shipping costs ----------
   Free shipping from 100 EUR, otherwise depends on the region. Example: calculateShipping(60, "de") -> 4.99 */
function calculateShipping(orderTotal, region) {
  var rates = { de: 4.99, eu: 9.99, world: 19.99 };
  var freeFrom = 100;
  var info = { cost: 0, free: false, missingForFree: 0, message: "" };

  if (isNaN(orderTotal) || orderTotal < 0) {
    info.message = "Please enter a valid order total.";
    return info;
  }
  if (!rates.hasOwnProperty(region)) {
    info.message = "Unknown shipping region.";
    return info;
  }
  if (orderTotal >= freeFrom) {
    info.free = true;
    info.message = "Free shipping!";
  } else {
    info.cost = rates[region];
    info.missingForFree = Math.round((freeFrom - orderTotal) * 100) / 100;
    info.message = "Shipping: \u20AC " + info.cost.toFixed(2) + ". Add \u20AC " + info.missingForFree.toFixed(2) + " more for free shipping.";
  }
  return info;
}

/* ---------- wiring for the demo section ---------- */
document.addEventListener("DOMContentLoaded", function () {
  var form = document.getElementById("extras-form");
  if (!form) { return; }

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var price = parseFloat(document.getElementById("extras-price").value);
    var code = document.getElementById("extras-code").value;
    var region = document.getElementById("extras-region").value;

    var disc = applyDiscountCode(price, code);
    var ship = calculateShipping(disc.newPrice, region);

    var d = document.getElementById("discount-output");
    d.textContent = disc.message + (disc.valid ? " New price: \u20AC " + disc.newPrice.toFixed(2) : "");
    d.style.color = disc.valid ? "green" : "var(--accent)";
    document.getElementById("shipping-output").textContent = ship.message;
  });
});
