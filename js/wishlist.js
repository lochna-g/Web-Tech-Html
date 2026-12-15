/* Wishlist heart buttons: toggles the product with fetch() and changes the heart without reloading.
   Guests are sent to the login page. Without JavaScript the button is a normal POST form. */
function initWishlistForms() {
  document.querySelectorAll(".js-wishlist-form").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      var button = form.querySelector(".wishlist-btn");
      fetch(form.getAttribute("action"), {
        method: "POST",
        body: new FormData(form),
        headers: { "X-Requested-With": "fetch" },
        credentials: "same-origin"
      }).then(function (response) { return response.json(); }).then(function (result) {
        if (result.login) { window.location.href = result.login; return; }
        if (!result.ok) { showShopMessage(result.message || "Could not update the wishlist.", false); return; }
        button.classList.toggle("is-on", result.on);
        button.setAttribute("aria-pressed", result.on ? "true" : "false");
        button.querySelector(".heart").innerHTML = result.on ? "&#9829;" : "&#9825;";
        button.querySelector(".wl-text").textContent = result.on ? "On your wishlist" : "Add to wishlist";
        showShopMessage(result.message, true, "wishlist.php", "View wishlist");
      }).catch(function () { form.submit(); });
    });
  });
}

/* deferred scripts normally run before DOMContentLoaded, but run now if the page is already parsed */
if (document.readyState === "loading") { document.addEventListener("DOMContentLoaded", initWishlistForms); } else { initWishlistForms(); }
