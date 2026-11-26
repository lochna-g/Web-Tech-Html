function addToCollection (productName, quantityId) {
    let quantity = document.getElementById(quantityId).value;

    if (Number(quantity) < 1 || !Number.isInteger(Number(quantity))) {
        alert("Please enter a valid quantity");
        return;
    }

    let collectionList = document.getElementById("collection-list");
    let item = document.createElement("li");

    item.textContent = productName + " - Quantity: " + quantity;

    let removeButton = document.createElement("button");

    removeButton.textContent = "Remove";
    removeButton.type = "button";

    removeButton.onclick = function() {
    item.remove();
};

item.appendChild(removeButton);
collectionList.appendChild(item);

}

function getTotalPrice(PriceWOTax) {
        return PriceWOTax * 1.19;
    }

function displayPrice() {
    let price = Number(document.getElementById("price").value);
    let totalPrice = getTotalPrice(price);

    document.getElementById("price-without-tax").textContent = price.toFixed(2) + " €";
    document.getElementById("price-with-tax").textContent = totalPrice.toFixed(2) + " €";
}