/* HypeStep - working shopping cart (client side only).
   The cart is kept in localStorage, so it survives page changes.
   Product pages: add <script src="../../js/cart.js" defer></script>  (the path depends on the folder depth)
   Cart page:     add <script src="js/cart.js" defer></script> */

var CART_KEY = "hypestep-cart";

function getCart() {
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch (e) { return []; }
}

function saveCart(cart) {
  try { localStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch (e) { /* storage not available */ }
}

function formatEuro(value) {
  return "\u20AC " + value.toFixed(2);
}

/* ---------- product page: read the data that is already shown on the page ---------- */
function readProductFromPage() {
  var name = document.querySelector(".product-info h1").textContent.trim();
  var priceText = document.querySelector(".product-price").textContent;           // "Price: €69.99"
  var price = parseFloat(priceText.replace(/[^0-9.,]/g, "").replace(",", "."));
  var id = name;
  document.querySelectorAll(".product-info li").forEach(function (li) {
    if (/^Product ID:/i.test(li.textContent.trim())) { id = li.textContent.split(":")[1].trim(); }
  });
  var img = document.querySelector(".product-photo img");
  return { id: id, name: name, price: price, img: img ? img.src : "" };
}

/* adds the item; the same product in the same size only increases the quantity */
function addToCart(item) {
  var cart = getCart();
  var existing = cart.find(function (c) { return c.id === item.id && c.size === item.size; });
  if (existing) { existing.qty += item.qty; } else { cart.push(item); }
  saveCart(cart);
  updateCartCount();
}

function removeFromCart(index) {
  var cart = getCart();
  cart.splice(index, 1);
  saveCart(cart);
  renderCart();
  updateCartCount();
}

function setQuantity(index, qty) {
  var cart = getCart();
  qty = parseInt(qty, 10);
  if (isNaN(qty) || qty < 1) { qty = 1; }
  cart[index].qty = qty;
  saveCart(cart);
  renderCart();
  updateCartCount();
}

function clearCart() {
  saveCart([]);
  renderCart();
  updateCartCount();
}

/* shows "Cart (3)" in the navigation */
function updateCartCount() {
  var count = getCart().reduce(function (sum, c) { return sum + c.qty; }, 0);
  document.querySelectorAll('.nav-links a[href$="shopppingcart.html"]').forEach(function (a) {
    a.textContent = count > 0 ? "Cart (" + count + ")" : "Cart";
  });
}

function handleAddClick(event) {
  event.preventDefault();
  var form = document.querySelector(".purchase-form");
  if (form && !form.reportValidity()) { return; }         // size must be selected, quantity must be >= 1

  var item = readProductFromPage();
  item.size = document.getElementById("shoe-size").value;
  item.qty = parseInt(document.getElementById("quantity").value, 10);
  if (isNaN(item.qty) || item.qty < 1) { item.qty = 1; }
  addToCart(item);

  var msg = document.getElementById("cart-message");
  if (!msg) {
    msg = document.createElement("p");
    msg.id = "cart-message";
    msg.setAttribute("aria-live", "polite");
    event.currentTarget.insertAdjacentElement("afterend", msg);
  }
  msg.textContent = item.qty + " x " + item.name + " (EU " + item.size + ") added to your cart. ";
  var link = document.createElement("a");
  link.href = document.querySelector('.nav-links a[href$="shopppingcart.html"]').getAttribute("href");
  link.textContent = "View cart";
  msg.appendChild(link);
}

/* ---------- cart page ---------- */
function renderCart() {
  var body = document.getElementById("cart-body");
  if (!body) { return; }                                   // not the cart page
  var cart = getCart();
  var total = 0;
  body.innerHTML = "";

  cart.forEach(function (item, index) {
    var lineTotal = item.price * item.qty;
    total += lineTotal;
    var tr = document.createElement("tr");

    var tdName = document.createElement("td");
    tdName.textContent = item.name;
    tr.appendChild(tdName);

    var tdSize = document.createElement("td");
    tdSize.textContent = "EU " + item.size;
    tr.appendChild(tdSize);

    var tdQty = document.createElement("td");
    var qty = document.createElement("input");
    qty.type = "number";
    qty.min = "1";
    qty.value = item.qty;
    qty.setAttribute("aria-label", "Quantity of " + item.name);
    qty.addEventListener("change", function () { setQuantity(index, qty.value); });
    tdQty.appendChild(qty);
    tr.appendChild(tdQty);

    var tdPrice = document.createElement("td");
    tdPrice.textContent = formatEuro(lineTotal);
    tr.appendChild(tdPrice);

    var tdBtn = document.createElement("td");
    var btn = document.createElement("button");
    btn.type = "button";
    btn.className = "btn-danger";
    btn.textContent = "Remove";
    btn.addEventListener("click", function () { removeFromCart(index); });
    tdBtn.appendChild(btn);
    tr.appendChild(tdBtn);

    body.appendChild(tr);
  });

  var hasItems = cart.length > 0;
  document.getElementById("cart-table").hidden = !hasItems;
  document.getElementById("cart-empty").hidden = hasItems;
  document.getElementById("cart-summary").hidden = !hasItems;
  document.getElementById("cart-total").textContent = formatEuro(total);

  var extras = document.getElementById("extras-price");   // prefill the discount/shipping form with the cart total
  if (extras) { extras.value = total.toFixed(2); }
}

document.addEventListener("DOMContentLoaded", function () {
  var addBtn = document.querySelector(".add-to-cart");
  if (addBtn) { addBtn.addEventListener("click", handleAddClick); }

  var clearBtn = document.getElementById("clear-cart");
  if (clearBtn) { clearBtn.addEventListener("click", clearCart); }

  renderCart();
  updateCartCount();
});
