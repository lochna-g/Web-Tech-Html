/* HypeStep cart script (works WITH the server-side session cart in includes/cart.php).
   The cart itself lives on the server. This file only improves the pages:
   - forms with class "js-cart-form" (add to cart) are sent with fetch(), so the page does not reload
   - the cart icon + number in the menu are updated, and a short message is shown
   Without JavaScript the forms still work as normal POST forms. */

var CART_ICON_EMPTY = '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>';
var CART_ICON_FILLED = CART_ICON_EMPTY.replace('fill="none"', 'fill="currentColor"');

/* shows the number of items and switches between the empty and the filled icon */
function updateCartIndicator(count) {
  var link = document.querySelector(".cart-link");
  if (!link) { return; }
  var badge = link.querySelector("[data-cart-count]");
  var icon = link.querySelector(".cart-icon");
  var filled = count > 0;
  link.classList.toggle("is-filled", filled);
  link.setAttribute("aria-label", filled ? "Cart, " + count + " item" + (count === 1 ? "" : "s") : "Cart, empty");
  if (badge) { badge.textContent = count; badge.hidden = !filled; }
  if (icon) { icon.innerHTML = filled ? CART_ICON_FILLED : CART_ICON_EMPTY; }
}

/* short message under the menu (role=status so screen readers announce it) */
function showShopMessage(text, ok, linkHref, linkLabel) {
  var box = document.getElementById("shop-message");
  if (!box) {
    box = document.createElement("div");
    box.id = "shop-message";
    box.setAttribute("role", "status");
    var main = document.querySelector("main");
    main.insertBefore(box, main.firstChild);
  }
  box.className = "notice " + (ok ? "notice-success" : "notice-error");
  box.textContent = text + " ";
  if (ok && linkHref) {
    var a = document.createElement("a");
    a.href = linkHref;
    a.textContent = linkLabel;
    box.appendChild(a);
  }
}

function sendCartForm(form) {
  var data = new FormData(form);
  return fetch(form.getAttribute("action"), {
    method: "POST",
    body: data,
    headers: { "X-Requested-With": "fetch" },
    credentials: "same-origin"
  }).then(function (response) { return response.json(); });
}

function initCartForms() {
  document.querySelectorAll(".js-cart-form").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      if (!form.checkValidity()) { return; }          // let the browser show "please select a size"
      event.preventDefault();
      sendCartForm(form).then(function (result) {
        showShopMessage(result.message, result.ok, "shoppingcart.php", "View cart");
        if (typeof result.count === "number") { updateCartIndicator(result.count); }
      }).catch(function () {
        form.submit();                                // network problem: fall back to the normal form post
      });
    });
  });
}

/* deferred scripts normally run before DOMContentLoaded, but run now if the page is already parsed */
if (document.readyState === "loading") { document.addEventListener("DOMContentLoaded", initCartForms); } else { initCartForms(); }