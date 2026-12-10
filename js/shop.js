function toggleShopOptions() {
    let options = document.getElementById("shop-options");
    let button = document.getElementById("shop-button");

    options.hidden = !options.hidden;

    button.setAttribute("aria-expanded", String(!options.hidden));
}